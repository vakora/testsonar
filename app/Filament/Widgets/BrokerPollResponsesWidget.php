<?php

namespace App\Filament\Widgets;

use App\Models\PollResponse;
use App\Models\User;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class BrokerPollResponsesWidget extends BaseWidget
{
    protected static ?string $heading = 'پاسخ‌های نظرسنجی کارگزاران';
    protected static ?int $sort = 3;
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                PollResponse::query()
                    ->with(['poll', 'user', 'company'])
                    ->whereHas('user', function (Builder $query) {
                        $query->whereHas('roles', function (Builder $roleQuery) {
                            $roleQuery->where('name', 'broker_user');
                        });
                    })
                    ->latest()
                    ->limit(10)
            )
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('نام کارگزار')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->color('primary')
                    ->icon('heroicon-o-user'),

                Tables\Columns\TextColumn::make('poll.title')
                    ->label('عنوان نظرسنجی')
                    ->searchable()
                    ->limit(30)
                    ->tooltip(function (PollResponse $record): ?string {
                        return $record->poll?->title;
                    }),

                Tables\Columns\TextColumn::make('company.company_name')
                    ->label('شرکت')
                    ->searchable()
                    ->limit(25)
                    ->color('info')
                    ->icon('heroicon-o-building-office'),

                Tables\Columns\TextColumn::make('score')
                    ->label('امتیاز میانگین')
                    ->badge()
                    ->color(fn ($state): string => match (true) {
                        $state >= 4 => 'success',
                        $state >= 3 => 'warning',
                        $state >= 2 => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn ($state): string => $state ? number_format($state, 1) . '/5' : 'بدون امتیاز'),

                Tables\Columns\TextColumn::make('total_score')
                    ->label('مجموع امتیاز')
                    ->numeric()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('answered_questions_count')
                    ->label('تعداد پاسخ')
                    ->state(function (PollResponse $record): int {
                        return $record->getAnsweredQuestionsCountAttribute();
                    })
                    ->badge()
                    ->color('info'),

                Tables\Columns\IconColumn::make('completed_at')
                    ->label('تکمیل شده')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),

                Tables\Columns\TextColumn::make('response_date')
                    ->label('تاریخ پاسخ')
                    ->dateTime('Y/m/d H:i')
                    ->sortable()
                    ->color('gray')
                    ->icon('heroicon-o-clock'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('completed')
                    ->label('وضعیت تکمیل')
                    ->options([
                        'completed' => 'تکمیل شده',
                        'incomplete' => 'ناتمام',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['value'] === 'completed',
                            fn (Builder $query): Builder => $query->whereNotNull('completed_at'),
                        )->when(
                            $data['value'] === 'incomplete',
                            fn (Builder $query): Builder => $query->whereNull('completed_at'),
                        );
                    }),

                Tables\Filters\SelectFilter::make('score_range')
                    ->label('محدوده امتیاز')
                    ->options([
                        'high' => 'بالا (4-5)',
                        'medium' => 'متوسط (2-4)',
                        'low' => 'پایین (0-2)',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['value'] === 'high',
                            fn (Builder $query): Builder => $query->where('score', '>=', 4),
                        )->when(
                            $data['value'] === 'medium',
                            fn (Builder $query): Builder => $query->whereBetween('score', [2, 4]),
                        )->when(
                            $data['value'] === 'low',
                            fn (Builder $query): Builder => $query->where('score', '<', 2),
                        );
                    }),
            ])
            ->actions([
                Tables\Actions\Action::make('view')
                    ->label('نمایش جزئیات')
                    ->url(fn (PollResponse $record): string => route('filament.admin.resources.poll-responses.view', $record))
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->openUrlInNewTab(),
            ])
            ->defaultSort('response_date', 'desc')
            ->paginated([10, 25, 50]);
    }

    public function getTableRecordsPerPageSelectOptions(): array
    {
        return [10, 25, 50];
    }
}
