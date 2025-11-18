<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\Login;
use App\Filament\Pages\Settings;
use App\Filament\Resources\AdminMenuResource;
use App\Filament\Widgets\BrokerPollResponsesWidget;
use App\Filament\Widgets\CompanyStatsWidget;
use App\Filament\Widgets\CompanyStatusChartWidget;
use App\Filament\Widgets\LatestCompaniesWidget;
use App\Filament\Widgets\LatestContactsWidget;
use App\Filament\Widgets\LatestPostsWidget;
use App\Http\Middleware\LoginRateLimit;
use App\Models\Setting;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\MenuItem;
use Filament\Navigation\NavigationGroup;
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
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Illuminate\Support\Facades\Cache; // Import Cache
use Filament\Pages\Auth\Login as DefaultLogin;

use Illuminate\Support\HtmlString;




class AdminPanelProvider extends PanelProvider
{

    public function panel(Panel $panel): Panel
    {


        $enableOtpLogin = (bool) Setting::where('key', 'login_otp')->value('value') ?? true; // Default to true if setting not found
        return $panel
            ->default()
            ->id('admin')
            ->path('backend')
            ->brandLogo(fn() => view('admin.components.admin-logo'))
            ->brandName(__('system.labels.brandName')) // 👈 Optional name next to logo
            ->login($enableOtpLogin ? Login::class : DefaultLogin::class) // Set custom login page
            ->sidebarCollapsibleOnDesktop()
            ->font('Vazirmatn') // Set the font name here
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
                Settings::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                CompanyStatsWidget::class,


                // Custom dashboard widgets in order
                CompanyStatsWidget::class,
                CompanyStatusChartWidget::class,
                LatestCompaniesWidget::class,
                BrokerPollResponsesWidget::class,
                LatestContactsWidget::class,

                // Default Filament widgets (optional)
                // Widgets\AccountWidget::class,
                // Widgets\FilamentInfoWidget::class,
            ])

            ->renderHook(
                'panels::topbar.start',
                fn(): string => view('filament.custom-topbar-button')->render()
            )

            ->navigationGroups([
                NavigationGroup::make()
                    ->label(__('system.navigation.content_group'))
                    ->icon('heroicon-o-document-text')
                    ->collapsed(),
                NavigationGroup::make()
                    ->label(__('system.navigation.user_group'))
                    ->icon('heroicon-o-users')
                    ->collapsed(),
                NavigationGroup::make()
                    ->label(__('menu-builder.navigation_group'))
                    ->icon('heroicon-o-users')
                    ->collapsed(),
                NavigationGroup::make()
                    ->label(__('menu-builder.navigation_group'))
                    ->icon('heroicon-o-users')
                    ->collapsed(),
                NavigationGroup::make()
                    ->label('مدیریت تیکت‌ها')
                    ->icon('heroicon-o-users')
                    ->collapsed(),
                NavigationGroup::make()
                    ->label(__('system.navigation.company_group'))
                    ->icon('heroicon-o-users')
                    ->collapsed(),
                NavigationGroup::make()
                    ->label(__('system.navigation.poll_group'))
                    ->icon('heroicon-o-hand-raised')
                    ->collapsed(),
                NavigationGroup::make()
                    ->label(__('system.navigation.system_group'))
                    ->icon('heroicon-o-cog-6-tooth')
                    ->collapsed(),
                NavigationGroup::make()
                    ->label(__('system.navigation.system_settings'))
                    ->icon('heroicon-o-cog-6-tooth')
                    ->collapsed(),
                // Add more groups as needed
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
            ])

            ->profile()

            // For the user menu customization, let's use a different approach
            ->renderHook(
                'panels::user-menu.before',
                function () {
                    $user = auth()->user();
                    $roleName = $this->getRoleName($user);

                    return "<div class='px-4 py-3'>
                        <p class='text-sm font-medium text-gray-900'>{$user->name}</p>
                        <p class='text-xs text-gray-500'>{$roleName}</p>
                    </div>";
                }
            )
            ->resources([
                AdminMenuResource::class,
                // Other resources...
            ])

            ->unsavedChangesAlerts()
            ->databaseNotifications()
            ->plugins([
                // CONDITIONAL PLUGIN REGISTRATION - This is the key fix!
                \Biostate\FilamentMenuBuilder\FilamentMenuBuilderPlugin::make(),

                \Awcodes\Curator\CuratorPlugin::make()
                    ->label(__('media.navigation.model'))
                    ->pluralLabel(__('media.navigation.plural'))
                    ->navigationLabel(__('media.navigation.plural'))
                    ->navigationIcon('heroicon-o-photo')
                    ->navigationGroup(__('system.navigation.content_group'))
                    ->navigationSort(10)
                    ->navigationCountBadge()
                    ->defaultListView('grid')
                    ->registerNavigation(function () {
                        $user = auth()->user();
                        return $user && !$user->isBrokerUser() && (
                            $user->isSuperAdmin() || $user->isAdmin()
                        );
                    })
            ])
            ->domains([
                'https://cppo.app',
                // Add any other domains you need
            ])->renderHook(
                'panels::body.end',
                function () {
                    $version = \App\Models\Setting::where('key', 'app_version')->value('value') ?? '1.0.0';
                    return view('admin.components.footer', compact('version'))->render();
                }
            )
            ->renderHook(
                'panels::body.end',
                fn(): string => new HtmlString(
                    '<link rel="stylesheet" href="' . asset('css/filament-custom.css') . '">' .
                        '<link rel="stylesheet" href="' . asset('css/filament-user-custom.css') . '">'
                )
            )->renderHook(
                'panels::head.end',
                function () {
                    $user = auth()->user();
                    return '<style>
                            /* Hide menu builder navigation items for broker users */
                            [data-group-label="مدیریت منوها"]{
                                display: none !important;
                            }
                        </style>';
                }
            ); // Register your theme file;
    }


    private function getRoleName($user): string
    {

        if ($user->isSuperAdmin()) {
            return __('superadmin.labels.singular');
        }

        if ($user->isAdmin()) {
            return __('adminuser.labels.singular');
        }

        if ($user->isBrokerUser()) {
            return __('broker.labels.singular');
        }

        if ($user->isReviewer()) {
            return __('revieweruser.labels.singular');
        }

        return 'User';
    }
}
