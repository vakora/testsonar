<?php

namespace App\Filament\Resources\ConferenceResource\Pages;

use App\Filament\Resources\ConferenceResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateConference extends CreateRecord
{
    protected static string $resource = ConferenceResource::class;

    // Auto-assign the user's state if not a superadmin
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (!auth()->user()->isSuperAdmin()) {
            $data['state_id'] = auth()->user()->state_id;
        }

        return $data;
    }
}
