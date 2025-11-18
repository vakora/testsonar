<?php

namespace App\Filament\Resources\AwardIndicatorResource\Pages;

use App\Filament\Resources\AwardIndicatorResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAwardIndicators extends ListRecords
{
    protected static string $resource = AwardIndicatorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
