<?php

namespace App\Filament\Resources\PollQuestionResource\Pages;

use App\Filament\Resources\PollQuestionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPollQuestion extends EditRecord
{
    protected static string $resource = PollQuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index', ['poll_id' => $this->record->poll_id]);
    }
}
