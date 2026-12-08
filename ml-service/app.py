from __future__ import annotations

import json
import math
import os
from contextlib import asynccontextmanager
from pathlib import Path
from typing import Any

import joblib
import pandas as pd
import struct
import xgboost.core
from fastapi import Body, FastAPI, HTTPException
from fastapi.exceptions import RequestValidationError
from fastapi.middleware.cors import CORSMiddleware
from fastapi.responses import JSONResponse


def _split_ubjson_top_level(buf: bytes) -> dict[str, bytes]:
    """Split top-level UBJSON object keys without altering inner model bytes."""
    def _read_len(pos: int) -> tuple[int, int]:
        tag = chr(buf[pos])
        pos += 1
        if tag == "i":
            return struct.unpack(">b", buf[pos : pos + 1])[0], pos + 1
        if tag == "U":
            return buf[pos], pos + 1
        if tag == "I":
            return struct.unpack(">h", buf[pos : pos + 2])[0], pos + 2
        if tag == "l":
            return struct.unpack(">i", buf[pos : pos + 4])[0], pos + 4
        if tag == "L":
            return struct.unpack(">q", buf[pos : pos + 8])[0], pos + 8
        raise ValueError(f"Unsupported UBJSON length tag: {tag!r}")

    def _skip_val(pos: int) -> int:
        tag = chr(buf[pos])
        pos += 1
        if tag in "ZNTF":
            return pos
        if tag in "iUC":
            return pos + 1
        if tag == "I":
            return pos + 2
        if tag in "ld":
            return pos + 4
        if tag in "LD":
            return pos + 8
        if tag == "S":
            n, pos = _read_len(pos)
            return pos + n
        if tag == "[":
            elem_type = None
            if chr(buf[pos]) == "$":
                elem_type = chr(buf[pos + 1])
                pos += 2
            count = None
            if chr(buf[pos]) == "#":
                pos += 1
                count, pos = _read_len(pos)
            if elem_type and count is not None:
                sizes = {"i": 1, "U": 1, "I": 2, "l": 4, "L": 8, "d": 4, "D": 8}
                return pos + sizes[elem_type] * count
            if count is not None:
                for _ in range(count):
                    pos = _skip_val(pos)
                return pos
            while chr(buf[pos]) != "]":
                pos = _skip_val(pos)
            return pos + 1
        if tag == "{":
            while chr(buf[pos]) != "}":
                klen, pos = _read_len(pos)
                pos += klen
                pos = _skip_val(pos)
            return pos + 1
        raise ValueError(f"Unsupported UBJSON value tag: {tag!r}")

    if not buf or buf[0:1] != b"{":
        raise ValueError("Invalid UBJSON object header")
    pos = 1
    slices: dict[str, bytes] = {}
    while chr(buf[pos]) != "}":
        klen, pos = _read_len(pos)
        key = buf[pos : pos + klen].decode("utf-8")
        pos += klen
        start = pos
        pos = _skip_val(pos)
        slices[key] = buf[start:pos]
    return slices


def _install_xgboost_cross_os_compat() -> None:
    """Allow XGBoost pickle buffers exported on Colab Linux/CUDA to load cleanly on Windows CPU."""
    orig_setstate = xgboost.core.Booster.__setstate__
    if getattr(orig_setstate, "_ovara_patched", False):
        return

    def _compat_setstate(self: xgboost.core.Booster, state_dict: dict[str, Any]) -> None:
        try:
            orig_setstate(self, dict(state_dict))
        except xgboost.core.XGBoostError:
            raw = bytes(state_dict["handle"])
            slices = _split_ubjson_top_level(raw)
            booster = xgboost.core.Booster()
            booster.load_model(bytearray(slices["Model"]))
            patched = dict(state_dict)
            patched["handle"] = booster.handle
            booster.handle = None
            self.__dict__.update(patched)

    _compat_setstate._ovara_patched = True  # type: ignore[attr-defined]
    xgboost.core.Booster.__setstate__ = _compat_setstate


_install_xgboost_cross_os_compat()

BASE_DIR = Path(__file__).resolve().parent
MODEL_DIR = BASE_DIR / "model"
MODEL_PATH = MODEL_DIR / "model_pcos_final.pkl"
METADATA_PATH = MODEL_DIR / "metadata_pcos.json"

WEIGHT_MIN_KG = 25.0
WEIGHT_MAX_KG = 200.0
HEIGHT_MIN_M = 1.2
HEIGHT_MAX_M = 2.2
BMI_MIN = 8.0
BMI_MAX = 90.0


class ModelState:
    model: Any = None
    metadata: dict[str, Any] = {}
    inferred_dataset_rows: int | None = None


state = ModelState()


def _infer_dataset_size(model: Any, meta: dict[str, Any]) -> int | None:
    """Read dataset size from metadata if provided, or infer from fitted estimator attributes (80:20 split)."""
    for key in ("jumlah_data", "n_samples", "dataset_rows"):
        if key in meta and isinstance(meta[key], (int, float)):
            return int(meta[key])

    n_train: int | None = None
    estimators = getattr(model, "estimators_", []) or []
    for est in estimators:
        target = est.steps[-1][1] if hasattr(est, "steps") else est
        if hasattr(target, "shape_fit_") and target.shape_fit_:
            n_train = int(target.shape_fit_[0])
            break
        if hasattr(target, "_n_samples") and target._n_samples:
            n_train = int(target._n_samples)
            break
        if hasattr(target, "n_samples_") and target.n_samples_:
            n_train = int(target.n_samples_)
            break

    if n_train is not None and n_train > 0:
        # Notebook Tahap 6 uses train_test_split(..., test_size=0.20)
        return int(round(n_train / 0.80))
    return None


@asynccontextmanager
async def lifespan(app: FastAPI):
    if not METADATA_PATH.exists():
        raise RuntimeError(f"Metadata file not found at {METADATA_PATH}")
    if not MODEL_PATH.exists():
        raise RuntimeError(f"Model file not found at {MODEL_PATH}")

    with METADATA_PATH.open("r", encoding="utf-8") as f:
        state.metadata = json.load(f)

    state.model = joblib.load(MODEL_PATH)
    state.inferred_dataset_rows = _infer_dataset_size(state.model, state.metadata)
    yield


app = FastAPI(
    title="Ovara PCOS Screening ML Service",
    description="FastAPI inference service wrapping the trained Colab PCOS screening model.",
    version="1.0.0",
    lifespan=lifespan,
)

allowed_origins_raw = os.getenv(
    "ALLOWED_ORIGINS",
    "http://127.0.0.1:8000,http://localhost:8000",
)
allowed_origins = [o.strip() for o in allowed_origins_raw.split(",") if o.strip()]

app.add_middleware(
    CORSMiddleware,
    allow_origins=allowed_origins,
    allow_credentials=False,
    allow_methods=["GET", "POST"],
    allow_headers=["Content-Type", "Accept"],
)


@app.exception_handler(RequestValidationError)
async def validation_exception_handler(request, exc: RequestValidationError):
    return JSONResponse(
        status_code=422,
        content={
            "detail": "Input tidak valid.",
            "errors": exc.errors(),
        },
    )


def _parse_float(value: Any, field_name: str) -> float:
    if isinstance(value, bool) or value is None or value == "":
        raise HTTPException(
            status_code=422,
            detail=f"Field '{field_name}' wajib berupa angka yang valid.",
        )
    try:
        num = float(value)
    except (TypeError, ValueError):
        raise HTTPException(
            status_code=422,
            detail=f"Field '{field_name}' harus berupa angka, diterima: {value!r}.",
        )
    if not math.isfinite(num):
        raise HTTPException(
            status_code=422,
            detail=f"Field '{field_name}' tidak boleh NaN atau tak hingga.",
        )
    return num


@app.get("/health")
def health() -> dict[str, str]:
    return {
        "status": "ok",
        "model": str(state.metadata.get("model_final", "unknown")),
    }


@app.get("/schema")
def schema() -> dict[str, Any]:
    meta = state.metadata
    features = meta.get("features", [])
    return {
        "tanggal_latih": meta.get("tanggal_latih"),
        "model_final": meta.get("model_final"),
        "set_fitur": meta.get("set_fitur"),
        "feature_count": len(features),
        "dataset_rows": state.inferred_dataset_rows,
        "features": features,
        "mapping": meta.get("mapping", {}),
        "input_numerik": meta.get("input_numerik", []),
        "bmi_dihitung_dari": meta.get("bmi_dihitung_dari", []),
        "zona_risiko": meta.get("zona_risiko", {}),
        "metrik_uji_80_20": meta.get("metrik_uji_80_20", {}),
        "metrik_cv": meta.get("metrik_cv", {}),
        "versi_library": meta.get("versi_library", {}),
        "peringatan": meta.get("peringatan", ""),
    }


@app.post("/predict")
def predict(payload: dict[str, Any] = Body(...)) -> dict[str, Any]:
    if not isinstance(payload, dict):
        raise HTTPException(status_code=422, detail="Body request harus berupa objek JSON.")

    meta = state.metadata
    features: list[str] = meta["features"]
    mapping: dict[str, dict[str, int]] = meta.get("mapping", {})
    bmi_sources: list[str] = meta.get("bmi_dihitung_dari", ["Weight_kg", "Height_m"])

    d = dict(payload)

    # Validate Weight_kg and Height_m whenever present or needed to compute BMI
    needs_bmi_calc = "BMI" in features and ("BMI" not in d or d["BMI"] is None or d["BMI"] == "")

    if "Weight_kg" in d and d["Weight_kg"] not in (None, "") or needs_bmi_calc:
        if "Weight_kg" not in d:
            raise HTTPException(
                status_code=422,
                detail="Field 'Weight_kg' wajib diisi untuk menghitung BMI (25–200 kg).",
            )
        weight_kg = _parse_float(d["Weight_kg"], "Weight_kg")
        if not (WEIGHT_MIN_KG <= weight_kg <= WEIGHT_MAX_KG):
            raise HTTPException(
                status_code=422,
                detail=f"Berat badan ('Weight_kg') harus berada di rentang {WEIGHT_MIN_KG:g}–{WEIGHT_MAX_KG:g} kg.",
            )
        d["Weight_kg"] = weight_kg

    if "Height_m" in d and d["Height_m"] not in (None, "") or needs_bmi_calc:
        if "Height_m" not in d:
            raise HTTPException(
                status_code=422,
                detail="Field 'Height_m' wajib diisi untuk menghitung BMI (1.2–2.2 m).",
            )
        height_m = _parse_float(d["Height_m"], "Height_m")
        if not (HEIGHT_MIN_M <= height_m <= HEIGHT_MAX_M):
            raise HTTPException(
                status_code=422,
                detail=f"Tinggi badan ('Height_m') harus berada di rentang {HEIGHT_MIN_M:g}–{HEIGHT_MAX_M:g} m.",
            )
        d["Height_m"] = height_m

    # Step 1 (Notebook Tahap 12): compute BMI if in features and not yet supplied
    if needs_bmi_calc and len(bmi_sources) >= 2:
        w_col, h_col = bmi_sources[0], bmi_sources[1]
        d["BMI"] = round(d[w_col] / (d[h_col] ** 2), 1)

    # Step 2 (Notebook Tahap 12): map categorical features & convert numeric features to float
    baris: dict[str, Any] = {}
    errors: dict[str, str] = {}

    for fitur in features:
        if fitur not in d or d[fitur] is None or d[fitur] == "":
            errors[fitur] = f"Field '{fitur}' wajib diisi."
            continue

        if fitur in mapping:
            raw_val = d[fitur]
            if not isinstance(raw_val, str) or raw_val not in mapping[fitur]:
                allowed = ", ".join(repr(k) for k in mapping[fitur].keys())
                errors[fitur] = f"Nilai '{raw_val}' tidak valid untuk '{fitur}'. Pilihan yang diizinkan: {allowed}."
            else:
                baris[fitur] = mapping[fitur][raw_val]
        else:
            val = _parse_float(d[fitur], fitur)
            if fitur == "BMI" and not (BMI_MIN <= val <= BMI_MAX):
                errors[fitur] = f"Nilai BMI ({val}) berada di luar rentang wajar ({BMI_MIN:g}–{BMI_MAX:g})."
            else:
                baris[fitur] = val

    if errors:
        first_msg = next(iter(errors.values()))
        raise HTTPException(
            status_code=422,
            detail={
                "message": first_msg,
                "errors": errors,
            },
        )

    # Step 3 (Notebook Tahap 12): DataFrame with exact column order -> predict_proba
    df_input = pd.DataFrame([baris])[features]
    prob = float(state.model.predict_proba(df_input)[0, 1])

    # Step 4 (Notebook Tahap 12): risk zone thresholds
    batas_bawah = float(meta["zona_risiko"]["batas_bawah"])
    batas_atas = float(meta["zona_risiko"]["batas_atas"])

    if prob <= batas_bawah:
        zone = "low"
    elif prob >= batas_atas:
        zone = "high"
    else:
        zone = "uncertain"

    # Step 5: Response contract
    return {
        "probability": round(prob, 3),
        "zone": zone,
    }
