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
        // Each public form gets its own limit per visitor, so filling the enroll form
        // does not block the same person from using the contact form a minute later.
        RateLimiter::for('forms', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip() . '|' . $request->route()?->getName());
        });

        // Slows down password guessing on the admin login page.
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by(strtolower((string) $request->input('email')) . '|' . $request->ip());
        });
    }
}
