<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        RateLimiter::for('predict', function (Request $request) {
            return Limit::perMinute(15)->by($request->ip())->response(function () {
                return response()->json([
                    'message' => __('messages.throttle_predict'),
                ], 429);
            });
        });

        RateLimiter::for('chat', function (Request $request) {
            return Limit::perMinute(20)->by($request->ip())->response(function () {
                return response()->json([
                    'message' => __('chat.error_throttled'),
                ], 429);
            });
        });
    }
}
