<?php

namespace App\Filament\Resources\PollQuestionResource\Pages;

use App\Filament\Resources\PollQuestionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPollQuestions extends ListRecords
{
    protected static string $resource = PollQuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
