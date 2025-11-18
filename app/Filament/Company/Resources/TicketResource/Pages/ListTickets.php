<?php
// app/Filament/Company/Resources/TicketResource/Pages/ListTickets.php

namespace App\Filament\Company\Resources\TicketResource\Pages;

use App\Filament\Company\Resources\TicketResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Components\Tab;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ListTickets extends ListRecords
{
    protected static string $resource = TicketResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('تیکت جدید')
                ->icon('heroicon-o-plus')
                ->color('primary'),
        ];
    }

    public function getTabs(): array
    {
        $user = Auth::user();

        return [
            'all' => Tab::make('همه تیکت‌ها')
                ->icon('heroicon-o-ticket')
                ->modifyQueryUsing(fn(Builder $query) => $query),

            'open' => Tab::make('باز')
                ->icon('heroicon-o-folder-open')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'open'))
                ->badge(fn() => $this->getTabBadgeCount('open')),

            'in_progress' => Tab::make('در حال بررسی')
                ->icon('heroicon-o-clock')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'in_progress'))
                ->badge(fn() => $this->getTabBadgeCount('in_progress')),

            'pending' => Tab::make('در انتظار')
                ->icon('heroicon-o-pause')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'pending'))
                ->badge(fn() => $this->getTabBadgeCount('pending')),

            'resolved' => Tab::make('حل شده')
                ->icon('heroicon-o-check-circle')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'resolved'))
                ->badge(fn() => $this->getTabBadgeCount('resolved')),

            'closed' => Tab::make('بسته شده')
                ->icon('heroicon-o-x-circle')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'closed'))
                ->badge(fn() => $this->getTabBadgeCount('closed')),
        ];
    }

    protected function getTabBadgeCount(string $status): int
    {
        try {
            return static::getResource()::getEloquentQuery()
                ->where('status', $status)
                ->count();
        } catch (\Exception $e) {
            return 0;
        }
    }

    protected function getHeaderWidgets(): array
    {
        return [
            // You can add widgets here if needed
        ];
    }
}
