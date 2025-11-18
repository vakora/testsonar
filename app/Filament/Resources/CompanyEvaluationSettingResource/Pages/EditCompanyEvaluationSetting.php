<?php

namespace App\Filament\Resources\CompanyEvaluationSettingResource\Pages;

use App\Filament\Resources\CompanyEvaluationSettingResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCompanyEvaluationSetting extends EditRecord
{
    protected static string $resource = CompanyEvaluationSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
