import type { Config, Context } from "@netlify/functions";
import modelBundle from "./_data/model_pcos_weights.json";

const WEIGHT_MIN_KG = 25.0;
const WEIGHT_MAX_KG = 200.0;
const HEIGHT_MIN_M = 1.2;
const HEIGHT_MAX_M = 2.2;
const BMI_MIN = 8.0;
const BMI_MAX = 90.0;

const COPY = {
  id: {
    invalidInput: "Beberapa jawaban belum sesuai format yang diminta. Mohon periksa kembali isian Anda.",
    disclaimer:
      "Hasil ini berasal dari model skrining awal berbasis gejala mandiri, BUKAN diagnosis medis. Hanya dokter yang dapat menegakkan diagnosis PCOS melalui wawancara klinis, pemeriksaan hormon, dan USG.",
    zones: {
      low: {
        badge: "Risiko Rendah",
        title: "Indikasi Risiko Rendah",
        summary:
          "Berdasarkan pola gejala yang Anda sampaikan, profil Anda saat ini berada pada zona risiko rendah terhadap pola PCOS di dalam model. Ini kabar yang menenangkan, namun tubuh tetap perlu dirawat dengan penuh perhatian.",
        steps: [
          "Pertahankan pola tidur cukup, gizi seimbang rendah gula tambahan, dan gerak tubuh teratur.",
          "Terus catat tanggal siklus haid Anda setiap bulan agar perubahan pola mudah dikenali.",
          "Bila di kemudian hari siklus berubah tidak teratur atau muncul keluhan baru, jangan ragu berkonsultasi ke dokter.",
        ],
      },
      uncertain: {
        badge: "Perlu Pemeriksaan Lebih Lanjut",
        title: "Hasil Belum Pasti — Disarankan Periksa ke Dokter",
        summary:
          'Sebagian gejala yang Anda rasakan memiliki irisan dengan pola PCOS, namun belum cukup tegas untuk ditarik ke satu sisi. Zona tengah ini sengaja dirancang agar kondisi yang meragukan tidak dipaksa menjadi sekadar "ya" atau "tidak".',
        steps: [
          "Jadwalkan konsultasi santai dengan dokter kandungan (Sp.OG) atau dokter umum untuk evaluasi menyeluruh.",
          "Bawa catatan siklus haid 3–6 bulan terakhir serta daftar gejala yang paling sering Anda rasakan.",
          "Mulai langkah kecil hidup sehat dari sekarang tanpa mengonsumsi obat atau suplemen hormon tanpa anjuran dokter.",
        ],
      },
      high: {
        badge: "Risiko Tinggi",
        title: "Indikasi Risiko Tinggi — Segera Konsultasi ke Dokter",
        summary:
          "Pola gejala yang Anda alami menunjukkan kemiripan kuat dengan profil responden PCOS pada data penelitian. Hasil ini bukan vonis dan PCOS sangat bisa dikelola dengan baik bersama tenaga medis yang tepat.",
        steps: [
          "Sebaiknya segera buat janji konsultasi dengan dokter spesialis kandungan (Sp.OG) atau endokrinologi.",
          "Dokter dapat melakukan pemeriksaan lanjutan yang akurat (seperti USG dan profil hormon sesuai kriteria Rotterdam).",
          "Tetap tenang: penanganan dini lewat pendampingan medis dan penyesuaian gaya hidup sangat membantu menjaga kualitas hidup.",
        ],
      },
    },
  },
  en: {
    invalidInput: "Some answers do not match the expected format. Please review your selections.",
    disclaimer:
      "This output comes from a symptom-based early screening model and is NOT a medical diagnosis. Only a qualified physician can diagnose PCOS through clinical history, hormone testing, and ultrasound.",
    zones: {
      low: {
        badge: "Low Risk",
        title: "Low Risk Indication",
        summary:
          "Based on the everyday signs you shared, your current profile falls within the model’s low-risk zone for PCOS patterns. While reassuring, continuing gentle care for your hormonal rhythm remains valuable.",
        steps: [
          "Keep nurturing consistent sleep, balanced whole-food nutrition low in refined sugars, and regular joyful movement.",
          "Continue tracking your monthly menstrual dates so any future shifts are easy to spot.",
          "If your cycle becomes irregular or new symptoms appear later on, feel comfortable checking in with a doctor.",
        ],
      },
      uncertain: {
        badge: "Further Checkup Recommended",
        title: "Inconclusive Pattern — Clinical Checkup Advised",
        summary:
          'Some of the signs you reported overlap with PCOS patterns, yet aren’t clear-cut enough to lean strictly one way. This middle zone is intentionally designed so borderline cases aren’t forced into a rigid "yes" or "no".',
        steps: [
          "Consider scheduling a relaxed visit with an OB-GYN or general practitioner for a fuller evaluation.",
          "Bring 3–6 months of menstrual cycle notes along with a list of symptoms you notice most often.",
          "Start supportive daily habits now, and avoid taking hormone-regulating supplements or medications without medical advice.",
        ],
      },
      high: {
        badge: "High Risk",
        title: "High Risk Indication — Please Consult a Physician",
        summary:
          "The symptom pattern you described closely aligns with PCOS profiles in the research dataset. Please remember this is not a verdict—PCOS is very manageable with timely, compassionate medical guidance.",
        steps: [
          "Schedule an appointment with an OB-GYN or endocrinologist for a proper clinical evaluation.",
          "A doctor can perform objective assessments (such as pelvic ultrasound and hormone panels under the Rotterdam criteria).",
          "Take heart: early awareness paired with tailored lifestyle and medical care makes a meaningful difference for long-term wellbeing.",
        ],
      },
    },
  },
} as const;

function sigmoid(z: number): number {
  return 1.0 / (1.0 + Math.exp(-z));
}

function libsvmProbClass1(decSk: number, A: number, B: number): number {
  const fApB = -decSk * A + B;
  let r01 =
    fApB >= 0
      ? 1.0 / (1.0 + Math.exp(fApB))
      : Math.exp(-fApB) / (1.0 + Math.exp(-fApB));
  r01 = Math.min(Math.max(r01, 1e-7), 1.0 - 1e-7);
  const r10 = 1.0 - r01;

  const Q00 = r10 * r10;
  const Q01 = -r01 * r10;
  const Q10 = -r10 * r01;
  const Q11 = r01 * r01;
  let p0 = 0.5;
  let p1 = 0.5;
  const eps = 0.0025;

  for (let iter = 0; iter < 100; iter++) {
    let Qp0 = Q00 * p0 + Q01 * p1;
    let Qp1 = Q10 * p0 + Q11 * p1;
    let pQp = p0 * Qp0 + p1 * Qp1;
    if (Math.max(Math.abs(Qp0 - pQp), Math.abs(Qp1 - pQp)) < eps) {
      break;
    }
    for (let t = 0; t < 2; t++) {
      if (t === 0) {
        const diff = (-Qp0 + pQp) / Q00;
        p0 += diff;
        pQp = (pQp + diff * (diff * Q00 + 2 * Qp0)) / (1 + diff) / (1 + diff);
        p0 /= 1 + diff;
        p1 /= 1 + diff;
        Qp0 = (Qp0 + diff * Q00) / (1 + diff);
        Qp1 = (Qp1 + diff * Q10) / (1 + diff);
      } else {
        const diff = (-Qp1 + pQp) / Q11;
        p1 += diff;
        pQp = (pQp + diff * (diff * Q11 + 2 * Qp1)) / (1 + diff) / (1 + diff);
        p0 /= 1 + diff;
        p1 /= 1 + diff;
        Qp0 = (Qp0 + diff * Q01) / (1 + diff);
        Qp1 = (Qp1 + diff * Q11) / (1 + diff);
      }
    }
  }
  return p1;
}

function evaluateStackingProbability(vec: number[]): number {
  // 1. XGBoost base estimator (exact float32 split thresholds)
  let margin = modelBundle.xgboost.base_margin;
  for (const tree of modelBundle.xgboost.trees) {
    let nid = 0;
    while (tree.l[nid] !== -1) {
      const fVal = Math.fround(vec[tree.i[nid]]);
      const cond = Math.fround(tree.c[nid]);
      nid = fVal < cond ? tree.l[nid] : tree.r[nid];
    }
    margin += tree.c[nid];
  }
  const pXgb = sigmoid(margin);

  // 2. SVM (RBF) base estimator
  const sMean = modelBundle.svm_rbf.mean;
  const sScale = modelBundle.svm_rbf.scale;
  const xs = vec.map((v, idx) => (v - sMean[idx]) / sScale[idx]);
  let dec = modelBundle.svm_rbf.intercept;
  const gamma = modelBundle.svm_rbf.gamma;
  const svs = modelBundle.svm_rbf.support_vectors;
  const dcs = modelBundle.svm_rbf.dual_coef;

  for (let s = 0; s < svs.length; s++) {
    const sv = svs[s];
    let sq = 0;
    for (let k = 0; k < xs.length; k++) {
      const d = sv[k] - xs[k];
      sq += d * d;
    }
    dec += dcs[s] * Math.exp(-gamma * sq);
  }
  const pSvm = libsvmProbClass1(dec, modelBundle.svm_rbf.probA, modelBundle.svm_rbf.probB);

  // 3. Logistic Regression base estimator
  const lMean = modelBundle.logreg.mean;
  const lScale = modelBundle.logreg.scale;
  let zLr = modelBundle.logreg.intercept;
  for (let i = 0; i < vec.length; i++) {
    const xl = (vec[i] - lMean[i]) / lScale[i];
    zLr += modelBundle.logreg.coef[i] * xl;
  }
  const pLr = sigmoid(zLr);

  // 4. Final Stacking Logistic Regression meta-estimator
  const mc = modelBundle.stacking_meta.coef;
  const zMeta =
    modelBundle.stacking_meta.intercept + mc[0] * pXgb + mc[1] * pSvm + mc[2] * pLr;
  return sigmoid(zMeta);
}

function parseFiniteNumber(val: unknown): number | null {
  if (typeof val === "boolean" || val === null || val === undefined || val === "") {
    return null;
  }
  const num = Number(val);
  return Number.isFinite(num) ? num : null;
}

export default async (req: Request, context: Context) => {
  if (req.method !== "POST") {
    return Response.json({ message: "Method not allowed" }, { status: 405 });
  }

  const cookieLocale = context.cookies.get("ovara_locale");
  const referer = req.headers.get("referer") || "";
  const isEnReferer = referer.includes("/en/") || referer.endsWith("/en");
  const locale: "id" | "en" =
    cookieLocale === "en" || (!cookieLocale && isEnReferer) ? "en" : "id";
  const t = COPY[locale];

  let body: Record<string, unknown>;
  try {
    const parsed = await req.json();
    if (!parsed || typeof parsed !== "object" || Array.isArray(parsed)) {
      return Response.json({ message: t.invalidInput }, { status: 422 });
    }
    body = { ...(parsed as Record<string, unknown>) };
  } catch {
    return Response.json({ message: t.invalidInput }, { status: 422 });
  }

  const meta = modelBundle.metadata;
  const features = meta.features;
  const mapping = meta.mapping as Record<string, Record<string, number>>;

  const needsBmi =
    features.includes("BMI") &&
    (body.BMI === undefined || body.BMI === null || body.BMI === "");

  if (needsBmi || (body.Weight_kg !== undefined && body.Weight_kg !== "")) {
    const w = parseFiniteNumber(body.Weight_kg);
    if (w === null || w < WEIGHT_MIN_KG || w > WEIGHT_MAX_KG) {
      return Response.json(
        {
          message:
            locale === "en"
              ? "Weight must be between 25 and 200 kg."
              : "Berat badan harus berada di antara 25 hingga 200 kg.",
        },
        { status: 422 }
      );
    }
    body.Weight_kg = w;
  }

  if (needsBmi || (body.Height_m !== undefined && body.Height_m !== "")) {
    const h = parseFiniteNumber(body.Height_m);
    if (h === null || h < HEIGHT_MIN_M || h > HEIGHT_MAX_M) {
      return Response.json(
        {
          message:
            locale === "en"
              ? "Height must be between 120 and 220 cm (1.20–2.20 m)."
              : "Tinggi badan harus berada di antara 120 hingga 220 cm (1,20–2,20 m).",
        },
        { status: 422 }
      );
    }
    body.Height_m = h;
  }

  if (needsBmi) {
    const w = body.Weight_kg as number;
    const h = body.Height_m as number;
    body.BMI = Math.round((w / (h * h)) * 10) / 10;
  }

  const vec: number[] = [];
  for (const feat of features) {
    const rawVal = body[feat];
    if (rawVal === undefined || rawVal === null || rawVal === "") {
      return Response.json({ message: t.invalidInput }, { status: 422 });
    }

    if (feat in mapping) {
      if (typeof rawVal !== "string" || !(rawVal in mapping[feat])) {
        return Response.json({ message: t.invalidInput }, { status: 422 });
      }
      vec.push(mapping[feat][rawVal]);
    } else {
      const numVal = parseFiniteNumber(rawVal);
      if (numVal === null || (feat === "BMI" && (numVal < BMI_MIN || numVal > BMI_MAX))) {
        return Response.json({ message: t.invalidInput }, { status: 422 });
      }
      vec.push(numVal);
    }
  }

  // Compute exact StackingClassifier probability (never logged or stored)
  const rawProb = evaluateStackingProbability(vec);
  const probability = Math.round(rawProb * 1000) / 1000;
  const percentage = Math.round(probability * 1000) / 10;

  const lowCutoff = meta.zona_risiko.batas_bawah;
  const highCutoff = meta.zona_risiko.batas_atas;
  const zone: "low" | "uncertain" | "high" =
    rawProb <= lowCutoff ? "low" : rawProb >= highCutoff ? "high" : "uncertain";

  const zCopy = t.zones[zone];

  return Response.json({
    probability,
    percentage,
    zone,
    zone_title: zCopy.title,
    zone_badge: zCopy.badge,
    zone_summary: zCopy.summary,
    zone_steps: zCopy.steps,
    disclaimer: t.disclaimer,
  });
};

export const config: Config = {
  path: "/predict",
  method: "POST",
  rateLimit: {
    action: "rate_limit",
    aggregateBy: ["ip", "domain"],
    windowSize: 60,
    windowLimit: 15,
  },
};
