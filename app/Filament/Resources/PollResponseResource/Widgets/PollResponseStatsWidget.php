<?php

namespace App\Filament\Resources\PollResponseResource\Widgets;

use App\Models\PollResponse;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Builder;

class PollResponseStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $query = $this->getEloquentQuery();

        return [
            Stat::make(__('polls.stats.total_responses'), $query->count())
                ->description(__('polls.stats.all_poll_responses'))
                ->descriptionIcon('heroicon-m-clipboard-document-check')
                ->color('primary'),

            Stat::make(__('polls.stats.average_score'), number_format($query->avg('score') ?? 0, 1) . '/10')
                ->description(__('polls.stats.overall_satisfaction'))
                ->descriptionIcon('heroicon-m-star')
                ->color($this->getScoreColor($query->avg('score') ?? 0)),

            Stat::make(__('polls.stats.high_scores'), $query->where('score', '>=', 8)->count())
                ->description(__('polls.stats.satisfied_customers'))
                ->descriptionIcon('heroicon-m-face-smile')
                ->color('success'),

            Stat::make(__('polls.stats.low_scores'), $query->where('score', '<=', 4)->count())
                ->description(__('polls.stats.needs_improvement'))
                ->descriptionIcon('heroicon-m-face-frown')
                ->color('danger'),
        ];
    }

    protected function getEloquentQuery(): Builder
    {
        $user = auth()->user();
        $query = PollResponse::query();

        // Get poll_id from URL parameter if it exists
        $pollId = request()->get('poll_id');
        if ($pollId) {
            $query->where('poll_id', $pollId);
        }

        if ($user->isSuperAdmin()) {
            return $query;
        }

        if ($user->isAdmin()) {
            return $query->whereHas('poll', function (Builder $query) use ($user) {
                $query->where(function ($q) use ($user) {
                    $q->where('created_by', $user->id)
                        ->orWhereHas('conference', function ($q) use ($user) {
                            $q->where('state_id', $user->state_id);
                        });
                });
            });
        }

        if ($user->hasRole('broker')) {
            return $query->where('responsed_by', $user->id);
        }

        return $query->whereNull('id');
    }

    protected function getScoreColor(float $score): string
    {
        return match (true) {
            $score >= 8 => 'success',
            $score >= 6 => 'warning',
            $score >= 4 => 'gray',
            default => 'danger',
        };
    }
}
