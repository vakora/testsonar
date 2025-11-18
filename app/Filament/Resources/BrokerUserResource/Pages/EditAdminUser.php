<?php

namespace App\Filament\Resources\BrokerUserResource\Pages;

use App\Filament\Resources\BrokerUserResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBrokerUser extends EditRecord
{
    protected static string $resource = BrokerUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
