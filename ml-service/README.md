# Ovara — ML Service (FastAPI)

Layanan inferensi Python FastAPI untuk memuat model skrining awal PCOS hasil pelatihan di Google Colab (`model/model_pcos_final.pkl` dan `model/metadata_pcos.json`).

> **Penting:** Layanan ini tidak menyimpan input maupun hasil prediksi pengguna ke disk atau database. Model dan daftar fitur dibaca dinamis dari `model/metadata_pcos.json` saat aplikasi dijalankan.

## Persyaratan

- Python 3.10+ (direkomendasikan menggunakan virtual environment `venv`)
- Versi library sesuai `model/metadata_pcos.json` (`scikit-learn==1.6.1`, `xgboost==3.4.1`, `catboost==1.2.10`, `lightgbm==4.6.0`, `pandas==2.2.3`)

## Instalasi & Menjalankan

Dari dalam folder `ml-service/`:

```powershell
# 1. Buat virtual environment
python -m venv .venv

# 2. Aktifkan virtual environment (Windows PowerShell)
.\.venv\Scripts\Activate.ps1
# (Untuk Linux/macOS: source .venv/bin/activate)

# 3. Instal dependensi sesuai versi model
pip install -r requirements.txt

# 4. Jalankan server FastAPI di port 8001
uvicorn app:app --host 127.0.0.1 --port 8001
```

## Variabel Lingkungan (Opsional)

- `ALLOWED_ORIGINS`: Daftar host Laravel yang diizinkan oleh CORS, dipisahkan koma (default: `http://127.0.0.1:8000,http://localhost:8000`).

## Kontrak Endpoint

1. **`GET /health`**
   Mengembalikan status layanan dan nama model aktif:
   ```json
   {"status": "ok", "model": "Stacking (Top-3 + LogReg)"}
   ```

2. **`GET /schema`**
   Mengembalikan daftar `features`, `mapping`, `input_numerik`, `bmi_dihitung_dari`, `zona_risiko`, `metrik_uji_80_20`, `metrik_cv`, dan informasi model lainnya untuk merender form serta halaman Metodologi secara dinamis.

3. **`POST /predict`**
   Menerima JSON jawaban pengguna (nilai kategori asli sesuai `mapping`, ditambah `Weight_kg` [25–200] dan `Height_m` [1.2–2.2] bila `BMI` belum dihitung), lalu mengembalikan:
   ```json
   {"probability": 0.842, "zone": "high"}
   ```
   Input di luar rentang atau kategori tidak dikenal akan ditolak dengan HTTP `422 Unprocessable Entity`.

## Memperbarui Model dari Colab

1. Jalankan ulang notebook `Prediksi_PCOS_Final.ipynb` di Google Colab hingga menghasilkan `model_pcos_final.pkl` dan `metadata_pcos.json`.
2. Ganti kedua file tersebut di dalam folder `ml-service/model/`.
3. Periksa `versi_library` pada `metadata_pcos.json`; sesuaikan `requirements.txt` bila versi berubah.
4. Restart proses `uvicorn app:app --port 8001`.
