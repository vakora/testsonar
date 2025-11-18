<?php
// app/Filament/Company/Resources/TicketResource.php

namespace App\Filament\Company\Resources;

use App\Filament\Company\Resources\TicketResource\Pages;
use App\Models\Ticket;
use App\Models\TicketDepartment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class TicketResource extends Resource
{
    protected static ?string $model = Ticket::class;

    protected static ?string $navigationIcon = 'heroicon-o-ticket';

    protected static ?string $navigationLabel = 'تیکت‌های پشتیبانی';

    protected static ?string $modelLabel = 'تیکت';

    protected static ?string $pluralModelLabel = 'تیکت‌ها';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make(2)
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('عنوان تیکت')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('عنوان مسئله خود را بنویسید...')
                            ->columnSpanFull(),

                        Forms\Components\Select::make('department_id')
                            ->label('دپارتمان')
                            ->relationship('department', 'name')
                            ->required()
                            ->preload()
                            ->placeholder('انتخاب دپارتمان مرتبط'),

                        Forms\Components\Select::make('priority')
                            ->label('اولویت')
                            ->options([
                                'low' => 'کم',
                                'medium' => 'متوسط',
                                'high' => 'زیاد',
                                'urgent' => 'فوری',
                            ])
                            ->default('medium')
                            ->required()
                            ->native(false),

                        Forms\Components\RichEditor::make('description')
                            ->label('شرح مسئله')
                            ->required()
                            ->placeholder('مسئله خود را به تفصیل شرح دهید...')
                            ->toolbarButtons([
                                'blockquote',
                                'bold',
                                'bulletList',
                                'italic',
                                'link',
                                'orderedList',
                                'redo',
                                'strike',
                                'underline',
                                'undo',
                            ])
                            ->columnSpanFull(),

                        Forms\Components\FileUpload::make('attachments')
                            ->label('فایل‌های پیوست')
                            ->multiple()
                            ->directory('ticket-attachments')
                            ->maxFiles(5)
                            ->maxSize(10240) // 10MB
                            ->acceptedFileTypes(['image/*', 'application/pdf', '.doc', '.docx', '.txt', '.zip', '.rar'])
                            ->downloadable()
                            ->previewable(false)
                            ->helperText('حداکثر 5 فایل با حجم کل 10 مگابایت')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('ticket_number')
                    ->label('شماره تیکت')
                    ->searchable()
                    ->sortable()
                    ->prefix('#')
                    ->badge()
                    ->color('primary')
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('title')
                    ->label('عنوان')
                    ->searchable()
                    ->sortable()
                    ->limit(50)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= 50) {
                            return null;
                        }
                        return $state;
                    }),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('وضعیت')
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'open' => 'باز',
                        'in_progress' => 'در حال بررسی',
                        'pending' => 'در انتظار',
                        'on_hold' => 'معلق',
                        'resolved' => 'حل شده',
                        'closed' => 'بسته شده',
                        default => 'نامشخص'
                    })
                    ->colors([
                        'info' => 'open',
                        'warning' => ['in_progress', 'pending'],
                        'gray' => ['on_hold', 'closed'],
                        'success' => 'resolved',
                    ]),

                Tables\Columns\BadgeColumn::make('priority')
                    ->label('اولویت')
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'low' => 'کم',
                        'medium' => 'متوسط',
                        'high' => 'زیاد',
                        'urgent' => 'فوری',
                        default => 'نامشخص'
                    })
                    ->colors([
                        'success' => 'low',
                        'warning' => 'medium',
                        'danger' => ['high', 'urgent'],
                    ]),

                Tables\Columns\TextColumn::make('department.name')
                    ->label('دپارتمان')
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('assignedUser.name')
                    ->label('تخصیص شده به')
                    ->placeholder('تخصیص نشده')
                    ->icon('heroicon-o-user'),

                Tables\Columns\TextColumn::make('messages_count')
                    ->label('پاسخ‌ها')
                    ->badge()
                    ->color('info')
                    ->state(function ($record) {
                        try {
                            if (method_exists($record, 'messages')) {
                                return $record->messages()->count();
                            }
                            return 0;
                        } catch (\Exception $e) {
                            return 0;
                        }
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ ایجاد')
                    ->dateTime('Y/m/d H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('last_message_at')
                    ->label('آخرین پیام')
                    ->since()
                    ->placeholder('هیچ پیامی وجود ندارد'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('وضعیت')
                    ->options([
                        'open' => 'باز',
                        'in_progress' => 'در حال بررسی',
                        'pending' => 'در انتظار',
                        'on_hold' => 'معلق',
                        'resolved' => 'حل شده',
                        'closed' => 'بسته شده',
                    ])
                    ->multiple(),

                Tables\Filters\SelectFilter::make('priority')
                    ->label('اولویت')
                    ->options([
                        'low' => 'کم',
                        'medium' => 'متوسط',
                        'high' => 'زیاد',
                        'urgent' => 'فوری',
                    ])
                    ->multiple(),

                Tables\Filters\SelectFilter::make('department_id')
                    ->label('دپارتمان')
                    ->relationship('department', 'name')
                    ->multiple()
                    ->preload(),

                Tables\Filters\Filter::make('my_tickets')
                    ->label('تیکت‌های من')
                    ->query(fn(Builder $query): Builder => $query->where('user_id', Auth::id()))
                    ->default(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('مشاهده'),
                Tables\Actions\EditAction::make()
                    ->label('ویرایش')
                    ->visible(fn($record) => $record->status === 'open' && $record->user_id === Auth::id()),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('حذف')
                        ->visible(fn() => Auth::user()->hasRole(['superadmin', 'admin'])),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->poll('30s'); // Auto refresh every 30 seconds
    }

    public static function getEloquentQuery(): Builder
    {
        $user = Auth::user();

        // Company users can only see their own tickets
        return parent::getEloquentQuery()
            ->where('user_id', $user->id)
            ->with(['department', 'user', 'assignedUser']);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTickets::route('/'),
            'create' => Pages\CreateTicket::route('/create'),
            'view' => Pages\ViewTicket::route('/{record}'),
            'edit' => Pages\EditTicket::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $user = Auth::user();
        if (!$user) return null;

        try {
            $count = static::getModel()::where('user_id', $user->id)
                ->whereIn('status', ['open', 'in_progress', 'pending'])
                ->count();
            return $count > 0 ? (string) $count : null;
        } catch (\Exception $e) {
            return null;
        }
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}
