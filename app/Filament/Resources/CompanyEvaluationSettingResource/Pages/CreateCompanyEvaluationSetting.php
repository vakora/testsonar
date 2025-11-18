<?php

namespace App\Filament\Resources\CompanyEvaluationSettingResource\Pages;

use App\Filament\Resources\CompanyEvaluationSettingResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCompanyEvaluationSetting extends CreateRecord
{
    protected static string $resource = CompanyEvaluationSettingResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
