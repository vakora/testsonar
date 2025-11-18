<?php

namespace App\Providers\Filament;

use App\Filament\Company\Resources\CompanyResource;
use App\Http\Middleware\EnsureUserHasCompanyRole;
use App\Http\Middleware\LoginRateLimit;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class CompanyPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('company')
            ->path('company')
            ->colors([
                'primary' => Color::Blue,
            ])
            ->login(\App\Filament\Pages\Auth\MyGovSSOLogin::class)
            ->brandLogo(fn() => view('admin.components.admin-logo'))
            ->brandName(__('system.labels.CompanybrandName')) //
            ->font('Vazirmatn') // Set the font name here
            ->discoverResources(in: app_path('Filament/Company/Resources'), for: 'App\\Filament\\Company\\Resources')
            ->discoverPages(in: app_path('Filament/Company/Pages'), for: 'App\\Filament\\Company\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])

            ->resources([
                CompanyResource::class,
            ])
            ->renderHook(
                'panels::body.end',
                function () {
                    $version = \App\Models\Setting::where('key', 'app_version')->value('value') ?? '1.0.0';
                    return view('admin.components.footer', compact('version'))->render();
                }
            )
            ->discoverWidgets(in: app_path('Filament/Company/Widgets'), for: 'App\\Filament\\Company\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
                LoginRateLimit::class,
            ])
            ->authMiddleware([
                Authenticate::class,
                EnsureUserHasCompanyRole::class,
            ])
            ->renderHook(
                'panels::sidebar.nav.start',
                fn(): string => $this->renderUserProfile()
            )->renderHook(
                'panels::body.end',
                fn(): string => new HtmlString(
                    '<link rel="stylesheet" href="' . asset('css/filament-user-panel-custom.css') . '">' .
                        '<style>' . $this->getUserProfileStyles() . '</style>'
                )
            );
    }



    private function renderUserProfile(): string
    {
        $user = auth()->user();

        if (!$user) {
            return '';
        }

        return view('filament.userpanel.components.user-profile-sidebar', [
            'user' => $user
        ])->render();
    }

    private function getUserProfileStyles(): string
    {
        return '
            .user-profile-sidebar {
                padding: 1rem;
                margin-bottom: 1rem;
                border-bottom: 1px solid rgb(117 150 217);
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                border-radius: 0.5rem;
                color: white;
            }

            .dark .user-profile-sidebar {
                border-bottom-color: rgb(55 65 81);
                background: linear-gradient(135deg, #4c1d95 0%, #581c87 100%);
            }

            .user-avatar {
                width: 3rem;
                height: 3rem;
                border-radius: 50%;
                object-fit: cover;
                border: 2px solid rgba(255, 255, 255, 0.3);
            }
            .user-info {
                margin-right: 1rem;
            }

            .user-info h3 {
                font-size: 0.875rem;
                font-weight: 600;
                margin: 0;
                color: white;
            }

            .user-info p {
                font-size: 0.75rem;
                margin: 0.25rem 0 0 0;
                color: rgba(255, 255, 255, 0.8);
            }

            .user-role-badge {
                display: inline-block;
                background: rgba(255, 255, 255, 0.2);
                color: white;
                padding: 0.125rem 0.5rem;
                border-radius: 9999px;
                font-size: 0.625rem;
                font-weight: 500;
                margin-top: 0.5rem;
            }

            .user-profile-actions {
                margin-top: 0.75rem;
                display: flex;
                gap: 0.5rem;
            }

            .profile-action-btn {
                background: rgba(255, 255, 255, 0.1);
                border: 1px solid rgba(255, 255, 255, 0.2);
                color: white;
                padding: 0.25rem 0.5rem;
                border-radius: 0.25rem;
                font-size: 0.75rem;
                text-decoration: none;
                transition: all 0.2s;
            }

            .profile-action-btn:hover {
                background: rgba(255, 255, 255, 0.2);
                color: white;
                text-decoration: none;
            }
        ';
    }
}
