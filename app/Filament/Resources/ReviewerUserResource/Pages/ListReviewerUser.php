<?php

namespace App\Filament\Resources\ReviewerUserResource\Pages;

use App\Filament\Resources\ReviewerUserResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListReviewerUser extends ListRecords
{
    protected static string $resource = ReviewerUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
