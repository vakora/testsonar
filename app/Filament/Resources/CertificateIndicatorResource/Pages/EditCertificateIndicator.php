<?php

namespace App\Filament\Resources\CertificateIndicatorResource\Pages;

use App\Filament\Resources\CertificateIndicatorResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCertificateIndicator extends EditRecord
{
    protected static string $resource = CertificateIndicatorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
