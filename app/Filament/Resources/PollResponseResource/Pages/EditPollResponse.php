<?php

namespace App\Filament\Resources\PollResponseResource\Pages;

use App\Filament\Resources\PollResponseResource;
use App\Models\PollQuestion;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPollResponse extends EditRecord
{
    protected static string $resource = PollResponseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Use the resource's mutateFormDataBeforeFill method
        return PollResponseResource::mutateFormDataBeforeFill($data);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Use the resource's processFormData method
        return PollResponseResource::mutateFormDataBeforeSave($data);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
