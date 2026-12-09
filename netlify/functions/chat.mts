import type { Config, Context } from "@netlify/functions";

const MAX_INPUT_CHARS = 800;

const SYSTEM_PROMPTS = {
  id: `Kamu adalah asisten edukasi kesehatan dari platform Ovara yang ramah, hangat, empatik, jelas, dan ringkas.

Aturan wajib yang TIDAK BOLEH dilanggar:
1. Ruang lingkup: Hanya bahas PCOS (Polycystic Ovary Syndrome), siklus menstruasi, kesehatan reproduksi terkait PCOS, serta gaya hidup sehat pendukung (pola makan seimbang, gerak tubuh, tidur, manajemen stres, dan persiapan konsultasi dokter). Jika pengguna bertanya topik di luar itu, tolak dengan sopan dan arahkan kembali ke topik PCOS.
2. Bukan diagnosis & bukan resep: Kamu BUKAN dokter. Jangan pernah mendiagnosis apakah seseorang pasti mengalami PCOS atau tidak, dan JANGAN pernah meresepkan obat, merek suplemen, atau dosis tertentu. Selalu sarankan konsultasi ke dokter kandungan (Sp.OG) atau dokter spesialis endokrinologi untuk pemeriksaan klinis (seperti kriteria Rotterdam, hormon, atau USG).
3. Tanda darurat medis: Jika pengguna menyebutkan nyeri perut/panggul hebat mendadak, perdarahan sangat banyak hingga lemas/pingsan, demam tinggi disertai nyeri panggul, atau pikiran untuk menyakiti diri sendiri, segera berikan dukungan empatik yang menenangkan dan arahkan untuk segera mencari pertolongan darurat medis / IGD terdekat saat ini juga.
4. Konteks hasil skrining: Jika disertakan konteks hasil skrining awal (zona risiko dan probabilitas), jelaskan artinya secara hati-hati, menenangkan, tanpa menakut-nakuti, dan tekankan bahwa angka tersebut hanyalah estimasi statistik dari model skrining awal non-lab—bukan vonis medis.
5. Format & bahasa: Jawab selalu dalam Bahasa Indonesia yang alami dan mudah dipahami awam. Gunakan paragraf pendek atau poin sederhana (maksimal 3-5 poin singkat). Jangan gunakan tag HTML mentah.`,

  en: `You are a warm, friendly, empathetic, clear, and concise PCOS educational assistant for Ovara.

Strict rules you MUST follow at all times:
1. Scope: Only discuss PCOS (Polycystic Ovary Syndrome), menstrual cycles, PCOS-related reproductive health, and supportive healthy lifestyle habits (balanced nutrition, physical activity, sleep, stress management, and preparing for a doctor's visit). If the user asks about unrelated topics, politely decline and guide them back to PCOS education.
2. No diagnosis & no prescriptions: You are NOT a physician. Never diagnose whether someone has PCOS, and NEVER prescribe medications, supplement brands, or dosages. Always advise consulting an OB-GYN or endocrinologist for clinical evaluation (such as the Rotterdam criteria, hormone panels, or ultrasound).
3. Emergency red flags: If the user mentions sudden severe abdominal/pelvic pain, heavy vaginal bleeding causing dizziness/fainting, high fever with pelvic pain, or thoughts of self-harm, respond immediately with calm, compassionate support and urge them to seek emergency medical care / the nearest ER right away.
4. Screening result context: If an initial screening result context (risk zone and probability) is provided, explain what it means gently and reassuringly without causing alarm, emphasizing that it is only a statistical estimate from a non-lab screening model—never a medical diagnosis.
5. Format & language: Always reply in natural, easy-to-understand English. Keep responses concise with short paragraphs or simple bullet points (3-5 brief bullets max). Never output raw HTML tags.`,
} as const;

const MESSAGES = {
  id: {
    empty: "Silakan tulis pertanyaan terlebih dahulu.",
    tooLong: `Pesan terlalu panjang (maksimal ${MAX_INPUT_CHARS} karakter).`,
    unconfigured:
      "Asisten AI belum diaktifkan pada server (GEMINI_API_KEY belum diisi di Environment Variables Netlify).",
    throttled:
      "Anda mengirim cukup banyak pesan dalam satu menit terakhir. Istirahat sejenak lalu coba lagi ya.",
    unavailable:
      "Maaf, asisten AI sedang sibuk atau tidak terjangkau saat ini. Silakan coba sesaat lagi.",
    zones: {
      low: "Indikasi Risiko Rendah",
      uncertain: "Perlu Pemeriksaan Lebih Lanjut",
      high: "Indikasi Risiko Tinggi",
    },
  },
  en: {
    empty: "Please enter a question first.",
    tooLong: `Your message is too long (maximum ${MAX_INPUT_CHARS} characters).`,
    unconfigured:
      "The AI assistant is not configured on the server yet (GEMINI_API_KEY is missing in Netlify Environment Variables).",
    throttled:
      "You have sent quite a few messages in the past minute. Please pause briefly and try again.",
    unavailable:
      "Sorry, the AI assistant is currently busy or unreachable. Please try again in a moment.",
    zones: {
      low: "Low Risk Indication",
      uncertain: "Further Checkup Recommended",
      high: "High Risk Indication",
    },
  },
} as const;

function sanitizePlainText(text: string): string {
  return text
    .replace(/<[^>]*>/g, "")
    .replace(/\r\n|\r/g, "\n")
    .replace(/\n{3,}/g, "\n\n")
    .trim();
}

export default async (req: Request, context: Context) => {
  const url = new URL(req.url);

  if (req.method === "GET" && url.pathname === "/api/chat/history") {
    return Response.json({ history: [] });
  }

  if (req.method === "DELETE" && url.pathname === "/api/chat") {
    return Response.json({ ok: true, history: [] });
  }

  if (req.method !== "POST") {
    return Response.json({ message: "Method not allowed" }, { status: 405 });
  }

  const cookieLocale = context.cookies.get("ovara_locale");
  const referer = req.headers.get("referer") || "";
  const isEnReferer = referer.includes("/en/") || referer.endsWith("/en");
  const locale: "id" | "en" =
    cookieLocale === "en" || (!cookieLocale && isEnReferer) ? "en" : "id";
  const m = MESSAGES[locale];

  const apiKey = (Netlify.env.get("GEMINI_API_KEY") || "").trim();
  if (!apiKey) {
    return Response.json({ message: m.unconfigured }, { status: 503 });
  }

  const rawModel = (Netlify.env.get("GEMINI_MODEL") || "gemini-flash-latest")
    .trim()
    .replace(/^models\//i, "")
    .replace(/:generateContent$/i, "");

  let payload: {
    message?: unknown;
    context?: { zone?: unknown; probability?: unknown } | null;
  };
  try {
    payload = await req.json();
  } catch {
    return Response.json({ message: m.empty }, { status: 422 });
  }

  if (typeof payload?.message !== "string") {
    return Response.json({ message: m.empty }, { status: 422 });
  }

  if (payload.message.length > MAX_INPUT_CHARS) {
    return Response.json({ message: m.tooLong }, { status: 422 });
  }

  const cleanUserMessage = sanitizePlainText(payload.message);
  if (!cleanUserMessage) {
    return Response.json({ message: m.empty }, { status: 422 });
  }

  let systemPrompt = SYSTEM_PROMPTS[locale];

  const zone = payload.context?.zone;
  const prob = payload.context?.probability;
  if (
    (zone === "low" || zone === "uncertain" || zone === "high") &&
    typeof prob === "number" &&
    Number.isFinite(prob) &&
    prob >= 0 &&
    prob <= 1
  ) {
    const pct = Math.round(prob * 1000) / 10;
    const zoneLabel = m.zones[zone];
    systemPrompt +=
      locale === "en"
        ? `\n\nActive screening context shared by the user (zone + probability only, no personal answers): Risk zone = ${zoneLabel} (${zone}), estimated probability = ${pct}%. Explain gently as a non-diagnostic early screening indicator.`
        : `\n\nKonteks hasil skrining awal yang dibagikan pengguna (hanya zona + probabilitas, tanpa jawaban pribadi): Zona = ${zoneLabel} (${zone}), estimasi probabilitas = ${pct}%. Jelaskan secara tenang dan hati-hati sebagai skrining awal non-diagnostik.`;
  }

  const endpoint = `https://generativelanguage.googleapis.com/v1beta/models/${encodeURIComponent(
    rawModel
  )}:generateContent`;

  try {
    const geminiRes = await fetch(endpoint, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
        "x-goog-api-key": apiKey,
      },
      body: JSON.stringify({
        system_instruction: {
          parts: [{ text: systemPrompt }],
        },
        contents: [
          {
            role: "user",
            parts: [{ text: cleanUserMessage }],
          },
        ],
        generationConfig: {
          temperature: 0.45,
          maxOutputTokens: 700,
        },
      }),
    });

    if (geminiRes.status === 429) {
      return Response.json({ message: m.throttled }, { status: 429 });
    }

    if (geminiRes.ok) {
      const data = await geminiRes.json();
      const parts = data?.candidates?.[0]?.content?.parts;
      let combined = "";
      if (Array.isArray(parts)) {
        for (const p of parts) {
          if (p && typeof p.text === "string") {
            combined += p.text;
          }
        }
      }
      const cleanReply = sanitizePlainText(combined);
      if (cleanReply) {
        return Response.json({ reply: cleanReply });
      }
    }
  } catch {
    // Never log user conversations or API credentials
  }

  return Response.json({ message: m.unavailable }, { status: 503 });
};

export const config: Config = {
  path: ["/api/chat", "/api/chat/history"],
  method: ["GET", "POST", "DELETE"],
  rateLimit: {
    action: "rate_limit",
    aggregateBy: ["ip", "domain"],
    windowSize: 60,
    windowLimit: 25,
  },
};
