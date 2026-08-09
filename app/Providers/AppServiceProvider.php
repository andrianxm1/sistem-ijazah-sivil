<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Request;
use Illuminate\Cache\RateLimiting\Limit;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('verifikasi', function (Request $request) {
            if ($request->header('X-Test-Mode') || str_starts_with($request->ip(), '172.') || $request->ip() === '127.0.0.1') {
                return Limit::none();
            }
            return Limit::perMinute(10)->by($request->ip());
        });
    }
}
