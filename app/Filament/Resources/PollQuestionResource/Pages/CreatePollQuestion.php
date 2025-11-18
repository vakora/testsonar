<?php

namespace App\Filament\Resources\PollQuestionResource\Pages;

use App\Filament\Resources\PollQuestionResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePollQuestion extends CreateRecord
{
    protected static string $resource = PollQuestionResource::class;



    protected function getRedirectUrl(): string
    {
        return PollQuestionResource::getUrl('index', ['poll_id' => $this->record->poll_id]);
    }
}
