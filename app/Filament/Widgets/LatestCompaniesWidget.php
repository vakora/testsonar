<?php

namespace App\Filament\Widgets;

use App\Models\Company;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestCompaniesWidget extends BaseWidget
{
    protected static ?string $heading = 'آخرین شرکت‌های ثبت شده';
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Company::query()
                    ->with(['state', 'productGroup', 'user'])
                    ->latest()
                    ->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('company_name')
                    ->label('نام شرکت')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->color('primary'),

                Tables\Columns\TextColumn::make('ceo_name')
                    ->label('مدیرعامل')
                    ->searchable()
                    ->limit(30),

                Tables\Columns\TextColumn::make('state.name')
                    ->label('استان')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('productGroup.name')
                    ->label('گروه محصول')
                    ->badge()
                    ->color('success')
                    ->limit(20),

                Tables\Columns\TextColumn::make('status')
                    ->label('وضعیت')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'review' => 'info',
                        'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'در انتظار تایید',
                        'approved' => 'تأیید شده',
                        'review' => 'در انتظار بررسی',
                        'rejected' => 'رد شده',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('ثبت کننده')
                    ->icon('heroicon-o-user')
                    ->color('gray'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ ثبت')
                    ->dateTime('Y/m/d H:i')
                    ->sortable()
                    ->color('gray')
                    ->icon('heroicon-o-clock'),
            ])
            ->actions([
                Tables\Actions\Action::make('view')
                    ->label('نمایش')
                    ->url(fn (Company $record): string => route('filament.admin.resources.companies.view', $record))
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->openUrlInNewTab(),
            ])
            ->paginated(false)
            ->searchable(false)
            ->defaultSort('created_at', 'desc');
    }

    public function getTableRecordsPerPageSelectOptions(): array
    {
        return [5];
    }
}
