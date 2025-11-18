<?php

namespace App\Filament\Resources\ConferenceResource\Pages;

use App\Filament\Resources\CompanyResource;
use App\Filament\Resources\ConferenceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListConference extends ListRecords
{
    protected static string $resource = ConferenceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

}
