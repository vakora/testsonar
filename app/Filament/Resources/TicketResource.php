<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TicketResource\Pages;
use App\Models\Ticket;
use App\Models\TicketDepartment;
use App\Models\TicketReply;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Tables\Actions\ActionGroup;

class TicketResource extends Resource
{
    protected static ?string $model = Ticket::class;

    protected static ?string $navigationIcon = 'heroicon-o-ticket';

    protected static ?string $navigationGroup = 'مدیریت تیکت‌ها';

    protected static ?int $navigationSort = 2;

    public static function getEloquentQuery(): Builder
    {
        $user = Auth::user();

        $query = parent::getEloquentQuery()
            ->with(['department', 'user', 'assignedUser'])
            ->withCount(['replies as unread_replies_count' => function ($query) {
                $query->where('is_read', false);
            }]);

        // Company users can only see their own tickets
        if ($user->hasRole('user') || $user->hasRole('company_user')) {
            return $query->where('user_id', $user->id);
        }

        // Admins and staff can see all tickets
        return $query;
    }

    public static function form(Form $form): Form
    {
        $user = Auth::user();
        $isCompanyUser = $user->hasRole('user') || $user->hasRole('company_user');

        return $form
            ->schema([
                Forms\Components\Section::make('اطلاعات پایه تیکت')
                    ->schema([
                        Forms\Components\TextInput::make('ticket_number')
                            ->label('شماره تیکت')
                            ->disabled()
                            ->dehydrated(false)
                            ->visible(fn($record) => $record !== null),

                        Forms\Components\TextInput::make('title')
                            ->label('عنوان')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\Select::make('department_id')
                            ->label('بخش')
                            ->options(TicketDepartment::active()->ordered()->pluck('name', 'id'))
                            ->required()
                            ->preload()
                            ->searchable(),

                        Forms\Components\Select::make('priority')
                            ->label('اولویت')
                            ->options([
                                'low' => 'کم',
                                'medium' => 'متوسط',
                                'high' => 'بالا',
                                'urgent' => 'فوری',
                            ])
                            ->default('medium')
                            ->required(),

                        Forms\Components\Textarea::make('description')
                            ->label('توضیحات')
                            ->required()
                            ->rows(4)
                            ->maxLength(10000),

                        Forms\Components\FileUpload::make('attachments')
                            ->label('فایل‌های پیوست')
                            ->multiple()
                            ->directory('ticket-attachments')
                            ->maxFiles(5)
                            ->maxSize(10240)
                            ->acceptedFileTypes([
                                'image/jpeg',
                                'image/png',
                                'image/gif',
                                'application/pdf',
                                'application/msword',
                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                'text/plain',
                                'application/zip',
                                'application/x-rar-compressed',
                            ])
                            ->helperText('حداکثر ۵ فایل با حجم کل ۱۰ مگابایت'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('اطلاعات مدیریتی')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('وضعیت')
                            ->options([
                                'open' => 'باز',
                                'in_progress' => 'در حال بررسی',
                                'resolved' => 'حل شده',
                                'closed' => 'بسته شده',
                            ])
                            ->default('open')
                            ->required(),

                        Forms\Components\Select::make('assigned_to')
                            ->label('واگذار شده به')
                            ->options(function () {
                                return User::whereHas('roles', function (Builder $query) {
                                    $query->whereIn('name', ['superadmin', 'admin', 'support']);
                                })->pluck('name', 'id');
                            })
                            ->searchable()
                            ->preload()
                            ->placeholder('واگذار نشده'),

                        Forms\Components\Select::make('user_id')
                            ->label('ایجاد شده توسط')
                            ->options(User::pluck('name', 'id'))
                            ->searchable()
                            ->preload()
                            ->default(Auth::id())
                            ->required(),

                        Forms\Components\DateTimePicker::make('resolved_at')
                            ->label('تاریخ حل شدن')
                            ->disabled()
                            ->dehydrated(false),

                        Forms\Components\DateTimePicker::make('closed_at')
                            ->label('تاریخ بسته شدن')
                            ->disabled()
                            ->dehydrated(false),
                    ])
                    ->columns(2)
                    ->visible(fn() => !$isCompanyUser),
            ]);
    }

    public static function table(Table $table): Table
    {
        $user = Auth::user();
        $isCompanyUser = $user->hasRole('user') || $user->hasRole('company_user');

        return $table
            ->columns([
                Tables\Columns\TextColumn::make('ticket_number')
                    ->label('شماره تیکت')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('شماره تیکت کپی شد'),

                Tables\Columns\TextColumn::make('title')
                    ->label('عنوان')
                    ->searchable()
                    ->sortable()
                    ->limit(50)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 50 ? $state : null;
                    }),

                Tables\Columns\TextColumn::make('department.name')
                    ->label('بخش')
                    ->badge()
                    ->color(fn($record) => $record?->department?->color ?? 'gray')
                    ->icon(fn($record) => $record?->department?->icon ?? 'heroicon-o-folder'),

                Tables\Columns\TextColumn::make('status')
                    ->label('وضعیت')
                    ->badge()
                    ->color(fn($record) => $record?->status_color ?? 'gray')
                    ->formatStateUsing(function (string $state): string {
                        return match ($state) {
                            'open' => 'باز',
                            'in_progress' => 'در حال بررسی',
                            'resolved' => 'حل شده',
                            'closed' => 'بسته شده',
                            default => $state,
                        };
                    }),

                Tables\Columns\TextColumn::make('priority')
                    ->label('اولویت')
                    ->badge()
                    ->color(fn($record) => $record?->priority_color ?? 'gray')
                    ->formatStateUsing(function (string $state): string {
                        return match ($state) {
                            'low' => 'کم',
                            'medium' => 'متوسط',
                            'high' => 'بالا',
                            'urgent' => 'فوری',
                            default => $state,
                        };
                    }),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('ایجاد شده توسط')
                    ->searchable()
                    ->sortable()
                    ->visible(fn() => !$isCompanyUser),

                Tables\Columns\TextColumn::make('assignedUser.name')
                    ->label('واگذار شده به')
                    ->default('واگذار نشده')
                    ->badge()
                    ->color(fn($state) => $state ? 'success' : 'gray'),

                Tables\Columns\IconColumn::make('has_attachments')
                    ->label('پیوست')
                    ->boolean()
                    ->trueIcon('heroicon-o-paper-clip')
                    ->falseIcon('')
                    ->state(fn($record) => !empty($record?->attachments)),

                Tables\Columns\TextColumn::make('unread_replies_count')
                    ->label('پاسخ‌های خوانده نشده')
                    ->badge()
                    ->color('danger')
                    ->state(fn($record) => $record?->unread_replies_count ?? 0)
                    ->visible(fn($record) => ($record?->unread_replies_count ?? 0) > 0),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ ایجاد')
                    ->jalaliDateTime('Y/m/d H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('resolved_at')
                    ->label('تاریخ حل شدن')
                    ->jalaliDateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('وضعیت')
                    ->options([
                        'open' => 'باز',
                        'in_progress' => 'در حال بررسی',
                        'resolved' => 'حل شده',
                        'closed' => 'بسته شده',
                    ])
                    ->multiple(),

                Tables\Filters\SelectFilter::make('priority')
                    ->label('اولویت')
                    ->options([
                        'low' => 'کم',
                        'medium' => 'متوسط',
                        'high' => 'بالا',
                        'urgent' => 'فوری',
                    ])
                    ->multiple(),

                Tables\Filters\SelectFilter::make('department_id')
                    ->label('بخش')
                    ->options(TicketDepartment::active()->pluck('name', 'id'))
                    ->multiple(),

                Tables\Filters\SelectFilter::make('assigned_to')
                    ->label('واگذار شده به')
                    ->options(function () {
                        return User::whereHas('roles', function (Builder $query) {
                            $query->whereIn('name', ['superadmin', 'admin', 'support']);
                        })->pluck('name', 'id');
                    })
                    ->multiple()
                    ->visible(fn() => !$isCompanyUser),

                Tables\Filters\Filter::make('created_at')
                    ->label('بازه تاریخ')
                    ->form([
                        Forms\Components\DatePicker::make('created_from')
                            ->jalali()
                            ->label('از تاریخ'),
                        Forms\Components\DatePicker::make('created_until')
                            ->jalali()
                            ->label('تا تاریخ'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    }),
            ])
            ->actions([
                ActionGroup::make([

                    Tables\Actions\ViewAction::make()
                        ->label('مشاهده'),

                    Tables\Actions\EditAction::make()
                        ->label('ویرایش')
                        ->visible(fn() => !$isCompanyUser),

                    // FIXED REPLY ACTION
                    Tables\Actions\Action::make('reply')
                        ->label('پاسخ دادن')
                        ->icon('heroicon-o-chat-bubble-left-right')
                        ->color('success')
                        ->form([
                            Forms\Components\Textarea::make('message')
                                ->label('پیام')
                                ->required()
                                ->rows(4)
                                ->maxLength(5000),

                            Forms\Components\FileUpload::make('attachments')
                                ->label('فایل‌های پیوست')
                                ->multiple()
                                ->directory('ticket-reply-attachments')
                                ->maxFiles(3)
                                ->maxSize(5120)
                                ->acceptedFileTypes([
                                    'image/jpeg',
                                    'image/png',
                                    'image/gif',
                                    'application/pdf',
                                    'text/plain',
                                ]),

                            Forms\Components\Checkbox::make('is_internal')
                                ->label('یادداشت داخلی (فقط برای کارکنان)')
                                ->visible(fn() => Auth::user()->hasAnyRole(['superadmin', 'admin', 'support']))
                                ->default(false),
                        ])
                        ->action(function (Ticket $record, array $data) {
                            // Create the reply
                            $reply = TicketReply::create([
                                'ticket_id' => $record->id,
                                'user_id' => Auth::id(),
                                'message' => $data['message'],
                                'attachments' => $data['attachments'] ?? null,
                                'is_internal' => $data['is_internal'] ?? false,
                                'is_read' => false,
                            ]);

                            // Update ticket status if needed
                            if ($record->status === 'open') {
                                $record->update(['status' => 'in_progress']);
                            }

                            // Send notification
                            Notification::make()
                                ->title('پاسخ با موفقیت ارسال شد')
                                ->success()
                                ->send();
                        })
                        ->modalHeading(fn(Ticket $record) => 'پاسخ به تیکت: ' . $record->ticket_number)
                        ->modalSubmitActionLabel('ارسال پاسخ')
                        ->modalCancelActionLabel('انصراف')
                        ->visible(fn(Ticket $record) => $record->status !== 'closed'),

                    Tables\Actions\DeleteAction::make()
                        ->label('حذف')
                        ->requiresConfirmation()
                        ->visible(fn() => !$isCompanyUser),

                    Tables\Actions\Action::make('transfer')
                        ->label('انتقال')
                        ->icon('heroicon-o-arrow-right-circle')
                        ->color('warning')
                        ->form([
                            Forms\Components\Select::make('to_user_id')
                                ->label('انتقال به')
                                ->options(User::whereHas('roles', function (Builder $query) {
                                    $query->whereIn('name', ['superadmin', 'admin', 'support']);
                                })->pluck('name', 'id'))
                                ->required()
                                ->searchable(),

                            Forms\Components\Textarea::make('reason')
                                ->label('دلیل انتقال')
                                ->maxLength(500),
                        ])
                        ->action(function (Ticket $record, array $data) {
                            $toUser = User::find($data['to_user_id']);
                            if ($toUser && method_exists($record, 'transferTo')) {
                                $record->transferTo($toUser, Auth::user(), $data['reason'] ?? null);

                                Notification::make()
                                    ->title('تیکت با موفقیت منتقل شد')
                                    ->success()
                                    ->send();
                            }
                        })
                        ->visible(fn($record) => method_exists($record, 'canBeTransferred') ? $record->canBeTransferred() : true),
                ])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('حذف گروهی')
                        ->requiresConfirmation()
                        ->visible(fn() => !$isCompanyUser),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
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

    public static function getNavigationLabel(): string
    {
        return 'تیکت‌ها';
    }

    public static function getModelLabel(): string
    {
        return 'تیکت';
    }

    public static function getPluralModelLabel(): string
    {
        return 'تیکت‌ها';
    }

    public static function getNavigationGroup(): string
    {
        return 'مدیریت تیکت‌ها';
    }

    public static function getNavigationBadge(): ?string
    {
        $user = Auth::user();

        if ($user->hasRole('user') || $user->hasRole('company_user')) {
            $count = static::getModel()::where('user_id', $user->id)
                ->whereIn('status', ['open', 'in_progress'])
                ->count();
        } else {
            $count = static::getModel()::whereIn('status', ['open', 'in_progress'])->count();
        }

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'warning';
    }

    public static function canCreate(): bool
    {
        return auth()->check();
    }

    public static function canEdit(Model $record): bool
    {
        $user = auth()->user();
        return $user && ($user->hasAnyRole(['superadmin', 'admin', 'support']) || $record->user_id === $user->id);
    }

    public static function canDelete(Model $record): bool
    {
        $user = auth()->user();
        return $user && $user->hasAnyRole(['superadmin', 'admin']);
    }

    public static function canView(Model $record): bool
    {
        $user = auth()->user();
        return $user && ($user->hasAnyRole(['superadmin', 'admin', 'support']) || $record->user_id === $user->id);
    }
}
