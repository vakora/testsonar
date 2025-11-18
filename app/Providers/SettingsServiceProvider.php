<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;

class SettingsServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton('settings', function ($app) {
            return new Setting();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Load settings from the database into the config
        if (Schema::hasTable('settings')) {
            foreach (Setting::all() as $setting) {
                config(['settings.'.$setting->key => $setting->value]);
            }
        }
    }
}
