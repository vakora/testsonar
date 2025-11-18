<?php

namespace App\Filament\Resources;

use Biostate\FilamentMenuBuilder\Filament\Resources\MenuResource as ResourcesMenuResource;
use Filament\Facades\Filament;
use Filament\Support\Assets\Css;
use Filament\Support\Facades\FilamentAsset;

class AdminMenuResource extends ResourcesMenuResource
{
    protected static ?string $navigationIcon = 'heroicon-o-bars-3';
    protected static ?string $slug = 'admin-menu';

    protected static bool $isDiscovered = false;


    public static function getNavigationGroup(): ?string
    {
        return __('system.navigation.system_group');
    }

    // Override the parent class's canGloballySearch method
    public static function canGloballySearch(): bool
    {
        return false;
    }

    // Add this method to register custom CSS
    public static function getStyles(): array
    {
        return [
            // Option 1: Register CSS file from public path
            'admin-menu-styles' => asset('css/admin-menu.css'),

            // Option 2: Use Filament's CSS asset registration
            Css::make('admin-menu-styles', resource_path('css/admin-menu.css')),
        ];
    }


    /**
     * Prevent broker users from accessing menu builder
     */
    public static function canViewAny(): bool
    {
        $user = auth()->user();

        return $user && !$user->isBrokerUser() && (
            $user->isSuperAdmin() || $user->isAdmin()
        );
    }

    // This will run when the class is loaded
    public static function boot()
    {
        parent::boot();


        // Register your CSS assets
        FilamentAsset::register(static::getStyles());

        Filament::registerRenderHook(
            'panels::head.end',
            fn(): string => '
                <style>
                    li[data-group-label*="مدیریت منوها"] {
                        display: none;
                    }
                </style>
            '
        );
    }
}
