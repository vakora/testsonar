<?php

namespace App\Providers;

use App\Facades\Settings;
use App\Filament\Resources\AdminMenuResource;
use App\Livewire\AwardIndicatorForm;
use App\Livewire\CertificateIndicatorForm;
use App\Livewire\HeaderMenu;
use App\Livewire\MainMenu;
use App\Services\MyGovSSOProvider;
use Illuminate\Support\ServiceProvider;
use BezhanSalleh\FilamentLanguageSwitch\LanguageSwitch;
use Filament\Facades\Filament;
use Filament\Notifications\Livewire\Notifications;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Gate;
use Laravel\Socialite\Facades\Socialite;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind('path.public', function () {
            return $this->app->basePath('public_html');
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        Gate::define('access-admin', function ($user) {
            return $user->roles->contains('name', 'admin');
        });

        Gate::define('access-superadmin', function ($user) {
            return $user->roles->contains('name', 'superadmin');
        });

        Blade::component('layouts.app', 'app-layout');


        $this->app->booted(function () {
            $resources = Filament::getResources();
            $filteredResources = array_filter($resources, function ($resource) {
                return $resource !== 'Biostate\\FilamentMenuBuilder\\Filament\\Resources\\MenuResource';
            });
        });


        View::composer('*', function ($view) {
            $view->with([
                'siteTitle' => Settings::get('site_title', 'Default Site Title'),
                'siteDescription' => Settings::get('site_description', 'Welcome to our site'),
                'siteLogo' => Settings::get('site_logo'),
            ]);
        });


        Blade::component('main-menu', MainMenu::class);
        Livewire::component('header-menu', HeaderMenu::class);

        Livewire::component('notifications', Notifications::class);

        //backend livewire components
        Livewire::component('certificate-indicator-form', CertificateIndicatorForm::class);
        Livewire::component('award-indicator-form', AwardIndicatorForm::class);


        Socialite::extend('mygovsso', function ($app) {
            $config = $app['config']['services.mygovsso'];
            return new MyGovSSOProvider(
                $app['request'],
                $config['client_id'],
                $config['client_secret'],
                $config['redirect']
            );
        });
    }
}
