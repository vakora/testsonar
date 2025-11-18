<?php

namespace App\Filament\Resources\BrokerUserResource\Pages;

use App\Filament\Resources\BrokerUserResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListbrokerUsers extends ListRecords
{
    protected static string $resource = BrokerUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->visible(fn() => auth()->user()->isSuperAdmin()),
        ];
    }
}
