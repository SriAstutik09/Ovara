import type { Config, Context } from "@netlify/functions";

export default async (req: Request, context: Context) => {
  let targetLocale = context.params?.locale || "";

  if (!targetLocale && req.method === "POST") {
    try {
      const body = await req.json();
      if (body && typeof body.locale === "string") {
        targetLocale = body.locale;
      }
    } catch {
      // Ignore parse error
    }
  }

  const locale: "id" | "en" = targetLocale === "en" ? "en" : "id";

  context.cookies.set({
    name: "ovara_locale",
    value: locale,
    path: "/",
    maxAge: 60 * 60 * 24 * 365,
    sameSite: "Lax",
  });

  if (req.method === "POST" && (req.headers.get("accept") || "").includes("application/json")) {
    return Response.json({ ok: true, locale });
  }

  // Determine corresponding bilingual static page (/ <-> /en/, /metodologi <-> /en/metodologi)
  const referer = req.headers.get("referer") || "";
  let isMethodology = false;
  try {
    const refUrl = new URL(referer);
    isMethodology = refUrl.pathname.includes("metodologi");
  } catch {
    isMethodology = referer.includes("metodologi");
  }

  let destination = "/";
  if (locale === "en") {
    destination = isMethodology ? "/en/metodologi/" : "/en/";
  } else {
    destination = isMethodology ? "/metodologi/" : "/";
  }

  return new Response(null, {
    status: 302,
    headers: {
      Location: destination,
      "Cache-Control": "no-store, no-cache, must-revalidate, max-age=0",
    },
  });
};

export const config: Config = {
  path: ["/locale/:locale", "/locale"],
  method: ["GET", "POST"],
};
