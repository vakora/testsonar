<?php

namespace App\Http\Middleware;

use Closure;
use Filament\Notifications\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfNotBroker
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && !auth()->user()->hasRole('broker')) {
            Notification::make()
                ->warning()
                ->title('Access Denied')
                ->body('You do not have the required broker role to access this panel.')
                ->persistent()
                ->send();

            return redirect()->route('filament.admin.pages.dashboard');
        }

        return $next($request);
    }
}
