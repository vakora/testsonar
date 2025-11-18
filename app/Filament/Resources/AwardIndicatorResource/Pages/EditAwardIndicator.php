<?php

namespace App\Filament\Resources\AwardIndicatorResource\Pages;

use App\Filament\Resources\AwardIndicatorResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAwardIndicator extends EditRecord
{
    protected static string $resource = AwardIndicatorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
