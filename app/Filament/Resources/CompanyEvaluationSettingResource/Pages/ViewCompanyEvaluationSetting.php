<?php

namespace App\Filament\Resources\CompanyEvaluationSettingResource\Pages;

use App\Filament\Resources\CompanyEvaluationSettingResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewCompanyEvaluationSetting extends ViewRecord
{
    protected static string $resource = CompanyEvaluationSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
