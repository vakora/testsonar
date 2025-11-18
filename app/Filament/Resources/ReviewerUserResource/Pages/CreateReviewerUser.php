<?php

namespace App\Filament\Resources\ReviewerUserResource\Pages;

use App\Filament\Resources\ReviewerUserResource;
use App\Models\Role;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateReviewerUser extends CreateRecord
{
    protected static string $resource = ReviewerUserResource::class;

    // Override the method to attach reviewer role

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Store the data first
        return $data;
    }
    protected function afterCreate(): void
    {
        // Use the assignRole method from your User model
        $this->record->assignRole('review');
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
