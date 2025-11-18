<?php

namespace App\Providers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;



use App\Filament\Broker\BrokerUserProvider;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [

        \App\Models\PostCategory::class => \App\Policies\PostCategoryPolicy::class,
        \App\Models\Post::class => \App\Policies\PostPolicy::class,
        \App\Models\Page::class => \App\Policies\PagePolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        // Define your gates here
        Gate::define('access-admin', function ($user) {
            return $user->roles->contains('name', 'admin');
        });

        Gate::define('access-superadmin', function ($user) {
            return $user->roles->contains('name', 'superadmin');
        });


        Gate::define('manage-pages', function ($user) {
            return $user->hasAnyPermission(['create-pages', 'edit-pages', 'delete-pages']);
        });

        Gate::define('manage-companies', function ($user) {
            return $user->hasAnyPermission(['review-companies', 'remove-companies']);
        });
    }
}
