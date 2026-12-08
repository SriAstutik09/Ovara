<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class LocaleController extends Controller
{
    public function switchGet(Request $request, string $locale): RedirectResponse
    {
        $this->applyLocale($request, $locale);

        return redirect($this->resolveSafeRedirectTarget($request))
            ->withHeaders([
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
                'Pragma' => 'no-cache',
            ]);
    }

    public function switch(Request $request): JsonResponse|RedirectResponse
    {
        $locale = (string) $request->input('locale', '');
        $this->applyLocale($request, $locale);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'locale' => app()->getLocale(),
            ]);
        }

        return redirect($this->resolveSafeRedirectTarget($request))
            ->withHeaders([
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
                'Pragma' => 'no-cache',
            ]);
    }

    private function applyLocale(Request $request, string $locale): void
    {
        $supported = config('app.supported_locales', ['id', 'en']);

        if (in_array($locale, $supported, true)) {
            $request->session()->put('locale', $locale);
            $request->session()->save();
            app()->setLocale($locale);

            Cookie::queue(cookie(
                name: 'ovara_locale',
                value: $locale,
                minutes: 60 * 24 * 365,
                path: '/',
                httpOnly: false,
                sameSite: 'lax',
            ));
        }
    }

    private function resolveSafeRedirectTarget(Request $request): string
    {
        $referer = (string) $request->headers->get('referer', '');

        if ($referer !== '') {
            $parsedHost = parse_url($referer, PHP_URL_HOST);
            $parsedPath = parse_url($referer, PHP_URL_PATH) ?: '/';

            if (
                ($parsedHost === null || strcasecmp($parsedHost, $request->getHost()) === 0)
                && ! str_starts_with($parsedPath, '/api/')
                && ! str_starts_with($parsedPath, '/locale')
            ) {
                return $parsedPath;
            }
        }

        return route('home', [], false);
    }
}
