<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\AdminUserResource;
use App\Models\Role;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateAdminUser extends CreateRecord
{
    protected static string $resource = AdminUserResource::class;

    protected function afterCreate(): void
    {
        // Use the assignRole method from your User model
        $this->record->assignRole('admin');
    }
}
