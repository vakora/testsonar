<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Filament\Notifications\Notification;

class EnsureUserHasCompanyRole
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('filament.company.auth.login');
        }

        // Check if user has the 'user' role slug
        if (!$user->roles->contains('slug', 'user')) {
            // Show notification and redirect
            Notification::make()
                ->title('دسترسی محدود')
                ->body('شما مجوز دسترسی به این پنل را ندارید. لطفاً با مدیر سیستم تماس بگیرید.')
                ->danger()
                ->persistent()
                ->send();

            Auth::logout();
            return redirect()->route('filament.company.auth.login')
                ->withErrors(['role' => 'شما مجوز دسترسی به این پنل را ندارید.']);
        }

        return $next($request);
    }
}
