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
        // Rate limit login: maks 5 percobaan / menit per identitas+IP.
        RateLimiter::for('login', function (Request $request) {
            $key = (string) ($request->input('nim') ?? $request->input('username') ?? '').'|'.$request->ip();

            return Limit::perMinute(5)->by($key)->response(function () {
                return back()->withInput()->with('error', 'Terlalu banyak percobaan. Coba lagi dalam 1 menit.');
            });
        });
    }
}
