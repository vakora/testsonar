<?php
// app/Http/Middleware/LoginRateLimit.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class LoginRateLimit
{
    public function handle(Request $request, Closure $next): Response
    {
        // Only apply to login POST requests
        if ($request->isMethod('POST') && $request->routeIs('filament.admin.auth.login')) {
            $key = 'login.' . $request->ip();

            if (RateLimiter::tooManyAttempts($key, 5)) {
                $seconds = RateLimiter::availableIn($key);

                return back()->withErrors([
                    'email' => "تعداد تلاش‌های شما بیش از حد مجاز است. لطفاً {$seconds} ثانیه دیگر تلاش کنید.",
                ]);
            }

            // Hit the rate limiter
            RateLimiter::hit($key, 60); // 60 seconds decay
        }

        $response = $next($request);

        // Clear rate limiter on successful login (redirect response)
        if ($request->isMethod('POST') && $request->routeIs('filament.admin.auth.login') && $response->isRedirect()) {
            $key = 'login.' . $request->ip();
            RateLimiter::clear($key);
        }

        return $response;
    }
}
