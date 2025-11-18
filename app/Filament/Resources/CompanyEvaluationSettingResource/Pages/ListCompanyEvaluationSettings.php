<?php

namespace App\Filament\Resources\CompanyEvaluationSettingResource\Pages;

use App\Filament\Resources\CompanyEvaluationSettingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCompanyEvaluationSettings extends ListRecords
{
    protected static string $resource = CompanyEvaluationSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('افزودن فیلد جدید'),
        ];
    }
}
