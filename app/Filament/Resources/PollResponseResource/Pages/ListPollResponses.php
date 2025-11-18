<?php



namespace App\Filament\Resources\PollResponseResource\Pages;

use App\Filament\Resources\PollResponseResource;
use App\Models\Poll;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Components\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListPollResponses extends ListRecords
{
    protected static string $resource = PollResponseResource::class;

    protected function getHeaderActions(): array
    {

        return [
            Actions\CreateAction::make()
                ->label(__('polls.response.create_response'))
                ->icon('heroicon-o-plus'),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make(__('polls.response.all_responses')),

            'private' => Tab::make(__('polls.response.private_responses'))
                ->modifyQueryUsing(fn(Builder $query) => $query->where('response_type', 'private')),

            'public' => Tab::make(__('polls.response.public_responses'))
                ->modifyQueryUsing(fn(Builder $query) => $query->where('response_type', 'public')),

            'high_scores' => Tab::make(__('polls.response.high_scores'))
                ->modifyQueryUsing(fn(Builder $query) => $query->where('score', '>=', 8))
                ->badge(fn() => $this->getModel()::where('score', '>=', 8)->count()),

            'low_scores' => Tab::make(__('polls.response.low_scores'))
                ->modifyQueryUsing(fn(Builder $query) => $query->where('score', '<=', 4))
                ->badge(fn() => $this->getModel()::where('score', '<=', 4)->count()),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            PollResponseResource\Widgets\PollResponseStatsWidget::class,
        ];
    }
}
