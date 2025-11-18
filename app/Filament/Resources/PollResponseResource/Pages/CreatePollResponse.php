<?php

namespace App\Filament\Resources\PollResponseResource\Pages;

use App\Filament\Resources\PollResponseResource;
use App\Models\PollQuestion;
use Filament\Resources\Pages\CreateRecord;

class CreatePollResponse extends CreateRecord
{
    protected static string $resource = PollResponseResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Use the resource's processFormData method
        return PollResponseResource::mutateFormDataBeforeCreate($data);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
