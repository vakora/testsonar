<?php

namespace App\Filament\Widgets;

use App\Models\Contact;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestContactsWidget extends BaseWidget
{
    protected static ?string $heading = 'آخرین پیام‌های تماس';
    protected static ?int $sort = 4;
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Contact::query()
                    ->latest()
                    ->limit(8)
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('نام')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->color('primary')
                    ->icon('heroicon-o-user'),

                Tables\Columns\TextColumn::make('email')
                    ->label('ایمیل')
                    ->searchable()
                    ->copyable()
                    ->color('info')
                    ->icon('heroicon-o-envelope'),

                Tables\Columns\TextColumn::make('phone')
                    ->label('تلفن')
                    ->searchable()
                    ->copyable()
                    ->color('gray')
                    ->icon('heroicon-o-phone'),

                Tables\Columns\TextColumn::make('subject')
                    ->label('موضوع')
                    ->searchable()
                    ->limit(30)
                    ->tooltip(function (Contact $record): ?string {
                        return $record->subject;
                    })
                    ->weight('medium'),

                Tables\Columns\TextColumn::make('message')
                    ->label('پیام')
                    ->limit(50)
                    ->tooltip(function (Contact $record): ?string {
                        return $record->message;
                    })
                    ->color('gray'),

                Tables\Columns\TextColumn::make('status')
                    ->label('وضعیت')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'new' => 'info',
                        'read' => 'warning',
                        'replied' => 'success',
                        'closed' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'new' => 'جدید',
                        'read' => 'خوانده شده',
                        'replied' => 'پاسخ داده شده',
                        'closed' => 'بسته شده',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ ارسال')
                    ->dateTime('Y/m/d H:i')
                    ->sortable()
                    ->color('gray')
                    ->icon('heroicon-o-clock'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('وضعیت')
                    ->options([
                        'new' => 'جدید',
                        'read' => 'خوانده شده',
                        'replied' => 'پاسخ داده شده',
                        'closed' => 'بسته شده',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('view')
                    ->label('نمایش')
                    ->url(fn (Contact $record): string => route('filament.admin.resources.contacts.view', $record))
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->openUrlInNewTab(),

                Tables\Actions\Action::make('mark_read')
                    ->label('علامت‌گذاری به عنوان خوانده شده')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->visible(fn (Contact $record): bool => $record->status === 'new')
                    ->action(function (Contact $record): void {
                        $record->update(['status' => 'read']);
                        $this->dispatch('$refresh');
                    }),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated(false);
    }

    public function getTableRecordsPerPageSelectOptions(): array
    {
        return [8];
    }
}
