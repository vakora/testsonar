<?php

namespace App\Filament\Resources\BrokerUserResource\Pages;

use App\Filament\Resources\BrokerUserResource;
use App\Models\Role;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateBrokerUser extends CreateRecord
{
    protected static string $resource = BrokerUserResource::class;

    protected function afterCreate(): void
    {
        // Use the assignRole method from your User model
        $this->record->assignRole('broker');
    }
}
