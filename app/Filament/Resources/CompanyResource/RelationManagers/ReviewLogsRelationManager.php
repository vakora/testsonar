<?php

namespace App\Filament\Resources\CompanyResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ReviewLogsRelationManager extends RelationManager
{
    protected static string $relationship = 'reviewLogs';

    protected static ?string $recordTitleAttribute = 'id';

    protected static ?string $title = 'تاریخچه ارزیابی ها';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('id')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ درخواست')
                    ->jalaliDateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('کاربر ناظر')
                    ->sortable(),
                Tables\Columns\TextColumn::make('action_type')
                    ->label('نوع عملیات')
                    ->badge()
                    ->formatStateUsing(fn(string $state): string => __("company.action_types.{$state}"))
                    ->color(fn(string $state): string => match ($state) {
                        'transfer' => 'warning',
                        'note' => 'info',
                        'status_change' => 'success',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('old_value')
                    ->label('از ')
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'open' => 'باز',
                        'in_progress' => 'در حال بررسی',
                        'review' => 'در حال بررسی',
                        'pending' => 'در انتظار',
                        'on_hold' => 'معلق',
                        'resolved' => 'حل شده',
                        'closed' => 'بسته شده',
                        default => 'نامشخص'
                    })
                    ->toggleable(),
                Tables\Columns\TextColumn::make('new_value')
                    ->label('به ')
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'open' => 'باز',
                        'in_progress' => 'در حال بررسی',
                        'review' => 'در حال بررسی',
                        'pending' => 'در انتظار',
                        'on_hold' => 'معلق',
                        'resolved' => 'حل شده',
                        'closed' => 'بسته شده',
                        default => 'نامشخص'
                    })
                    ->toggleable(),
                Tables\Columns\TextColumn::make('relatedUser.name')
                    ->label('کاربر دریافت کننده')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('notes')
                    ->label('یادداشت')
                    ->wrap()
                    ->limit(50)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();

                        if (strlen($state) <= 50) {
                            return null;
                        }

                        return $state;
                    }),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('action_type')
                    ->options([
                        'note' => 'Notes',
                        'transfer' => 'Transfers',
                        'status_change' => 'Status Changes',
                    ])
                    ->label('Action Type'),
                Tables\Filters\SelectFilter::make('user_id')
                    ->relationship('user', 'name')
                    ->label('Admin'),
            ])
            ->headerActions([
                // We'll add a custom action to add notes directly
                Tables\Actions\Action::make('addNote')
                    ->label(function () {
                        if (auth()->user()->isSuperAdmin()) {
                            return __('company.fields.addNote'); // e.g., "Add Administrative Note"
                        }
                        return __('company.fields.user_addNote'); // e.g., "Add Note"
                    })
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->form([
                        Forms\Components\Textarea::make('notes')
                            ->label(__('company.fields.review_notes'))
                            ->required()
                            ->columnSpanFull(),
                    ])
                    ->visible(function ($record) {

                        $company = $this->getOwnerRecord();
                        // Hide if company status is 'pending'
                        if ($company->status === 'pending') {
                            return false;
                        }

                        // Hide if no review records exist
                        // Adjust this based on your actual review relationship name
                        if (!$company->reviewLogs()->exists()) {
                            return false;
                        }

                        // Additional role-based visibility (optional)
                        $user = auth()->user();
                        return $user->isSuperAdmin() || $user->isAdmin() || $user->isReviewer();
                    })
                    ->action(function (array $data): void {
                        $company = $this->getOwnerRecord();

                        $company->addReviewLog(
                            actionType: 'note',
                            notes: $data['notes']
                        );
                    }),
            ])
            ->actions([
                // View details action
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                // No bulk actions needed
            ])
            ->emptyStateHeading('هیچ نظارتی وجود ندارد')
            ->emptyStateDescription('این پرونده هنوز بررسی  نشده است.')
            ->emptyStateIcon('heroicon-o-document-text');;
    }
}
