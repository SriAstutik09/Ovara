<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = config('app.supported_locales', ['id', 'en']);

        $queryLocale = $request->query('lang');
        $sessionLocale = $request->session()->get('locale');
        $cookieLocale = $request->cookie('ovara_locale');

        if (is_string($queryLocale) && in_array($queryLocale, $supported, true)) {
            $locale = $queryLocale;
            $request->session()->put('locale', $locale);
            Cookie::queue(cookie('ovara_locale', $locale, 60 * 24 * 365, '/', null, null, false, false, 'lax'));
        } elseif (is_string($sessionLocale) && in_array($sessionLocale, $supported, true)) {
            $locale = $sessionLocale;
        } elseif (is_string($cookieLocale) && in_array($cookieLocale, $supported, true)) {
            $locale = $cookieLocale;
            $request->session()->put('locale', $locale);
        } else {
            $locale = $this->detectFromHeader($request, $supported) ?? config('app.locale', 'id');
            $request->session()->put('locale', $locale);
        }

        App::setLocale($locale);

        $response = $next($request);

        // Pastikan browser tidak menampilkan cache HTML bahasa sebelumnya setelah berganti bahasa
        $contentType = (string) $response->headers->get('Content-Type', '');
        if ($request->isMethod('GET') && (str_contains($contentType, 'text/html') || $contentType === '')) {
            $response->headers->set('Cache-Control', 'no-cache, private, must-revalidate');
            $response->headers->set('Vary', 'Cookie, Accept-Language');
        }

        return $response;
    }

    private function detectFromHeader(Request $request, array $supported): ?string
    {
        $accept = (string) $request->header('Accept-Language', '');
        if ($accept === '') {
            return null;
        }

        foreach (explode(',', $accept) as $segment) {
            $tag = strtolower(trim(explode(';', $segment)[0]));
            $primary = substr($tag, 0, 2);
            if (in_array($primary, $supported, true)) {
                return $primary;
            }
        }

        return null;
    }
}
