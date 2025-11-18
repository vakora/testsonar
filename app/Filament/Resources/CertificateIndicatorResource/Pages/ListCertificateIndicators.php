<?php

namespace App\Filament\Resources\CertificateIndicatorResource\Pages;

use App\Filament\Resources\CertificateIndicatorResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCertificateIndicators extends ListRecords
{
    protected static string $resource = CertificateIndicatorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
