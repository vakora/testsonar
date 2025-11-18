<?php

namespace App\Filament\Resources\SuperAdminResource\Pages;

use App\Filament\Resources\AdminUserResource;
use App\Filament\Resources\SuperAdminResource;
use App\Models\Role;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateSuperAdmin extends CreateRecord
{
    protected static string $resource = SuperAdminResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Store the data first
        return $data;
    }

    protected function afterCreate(): void
    {
        $this->record->assignRole('superadmin');
    }
}
