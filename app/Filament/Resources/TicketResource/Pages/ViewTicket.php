<?php
// app/Filament/Resources/TicketResource/Pages/ViewTicket.php

namespace App\Filament\Resources\TicketResource\Pages;

use App\Filament\Resources\TicketResource;
use App\Models\User;
use Filament\Actions;
use Filament\Forms;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Enums\FontWeight;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ViewTicket extends ViewRecord
{
    protected static string $resource = TicketResource::class;

    protected function getHeaderActions(): array
    {
        $user = Auth::user();
        $isAdmin = $user->hasAnyRole(['superadmin', 'admin', 'review', 'broker']);
        $actions = [];

        // Edit action for admins
        if ($isAdmin) {
            $actions[] = Actions\EditAction::make()
                ->label('ویرایش')
                ->color('primary');
        }

        // Transfer action
        if ($isAdmin) {
            $actions[] = Actions\Action::make('transfer')
                ->label('انتقال تیکت')
                ->icon('heroicon-o-arrow-right-circle')
                ->color('warning')
                ->visible(function () use ($user) {
                    // Hide transfer action for admin role
                    return !$user->hasRole('admin') && $user->hasAnyRole(['superadmin', 'review', 'broker']);
                })
                ->form([
                    Forms\Components\Select::make('assigned_to')
                        ->label('انتقال به')
                        ->options(function () use ($user) {
                            $allowedRoles = [];

                            // Define allowed roles based on current user role
                            if ($user->hasRole('superadmin')) {
                                $allowedRoles = ['superadmin', 'review', 'broker'];
                            } elseif ($user->hasRole('review')) {
                                $allowedRoles = ['review', 'broker'];
                            } elseif ($user->hasRole('broker')) {
                                $allowedRoles = ['broker', 'review'];
                            }

                            // Get users grouped by role
                            $groupedOptions = [];

                            foreach ($allowedRoles as $roleSlug) {
                                $users = User::whereHas('roles', function (Builder $query) use ($roleSlug) {
                                    $query->where('slug', $roleSlug);
                                })
                                    ->where('id', '!=', $user->id) // Exclude current user
                                    ->where('id', '!=', $this->record->assigned_to) // Exclude currently assigned user
                                    ->get();

                                if ($users->isNotEmpty()) {
                                    // Convert role slug to display name
                                    $roleDisplayName = match ($roleSlug) {
                                        'superadmin' => 'مدیر کل',
                                        'review' => 'ارزیاب',
                                        'broker' => 'شرکت افکارسنجی',
                                        default => ucfirst($roleSlug)
                                    };

                                    // Create the group array
                                    $groupedOptions[$roleDisplayName] = [];

                                    foreach ($users as $targetUser) {
                                        $groupedOptions[$roleDisplayName][$targetUser->id] = $targetUser->name;
                                    }
                                }
                            }

                            return $groupedOptions;
                        })
                        ->required()
                        ->native(false)
                        ->placeholder('انتخاب کاربر...')
                        ->searchable(),

                    Forms\Components\Textarea::make('reason')
                        ->label('دلیل انتقال')
                        ->maxLength(500)
                        ->rows(3)
                        ->placeholder('دلیل انتقال این تیکت را بنویسید...'),
                ])
                ->action(function (array $data) use ($user) {
                    $toUser = User::find($data['assigned_to']);

                    // Call transferTo with correct parameters: $toUser, $fromUser, $reason
                    $this->record->transferTo($toUser, $user, $data['reason'] ?? null);

                    Notification::make()
                        ->title('تیکت با موفقیت منتقل شد')
                        ->body("تیکت به {$toUser->name} منتقل شد")
                        ->success()
                        ->send();

                    $this->redirect(TicketResource::getUrl('view', ['record' => $this->record->getKey()]));
                });
        }


        // Change Status action
        if ($isAdmin) {
            $actions[] = Actions\Action::make('change_status')
                ->label('تغییر وضعیت')
                ->icon('heroicon-o-arrow-path')
                ->color('info')
                ->form([
                    Forms\Components\Select::make('status')
                        ->label('وضعیت جدید')
                        ->options([
                            'open' => 'باز',
                            'in_progress' => 'در حال بررسی',
                            'pending' => 'در انتظار',
                            'on_hold' => 'معلق',
                            'resolved' => 'حل شده',
                            'closed' => 'بسته شده',
                        ])
                        ->required()
                        ->native(false)
                        ->placeholder('انتخاب وضعیت جدید...'),

                    Forms\Components\Textarea::make('reason')
                        ->label('دلیل تغییر وضعیت')
                        ->rows(3)
                        ->placeholder('دلیل تغییر وضعیت را بنویسید...'),
                ])
                ->action(function (array $data) {
                    $oldStatus = $this->record->status;

                    if (method_exists($this->record, 'changeStatus')) {
                        $this->record->changeStatus($data['status'], $data['reason'] ?? null);
                    } else {
                        $this->record->update(['status' => $data['status']]);
                    }

                    $statusLabels = [
                        'open' => 'باز',
                        'in_progress' => 'در حال بررسی',
                        'pending' => 'در انتظار',
                        'on_hold' => 'معلق',
                        'resolved' => 'حل شده',
                        'closed' => 'بسته شده',
                    ];

                    Notification::make()
                        ->title('وضعیت تغییر کرد')
                        ->body('وضعیت تیکت به ' . $statusLabels[$data['status']] . ' تغییر یافت')
                        ->success()
                        ->send();

                    $this->redirect(TicketResource::getUrl('view', ['record' => $this->record->getKey()]));
                });
        }

        // Reply action
        $actions[] = Actions\Action::make('reply')
            ->label('افزودن پاسخ')
            ->icon('heroicon-o-chat-bubble-left-right')
            ->color('success')
            ->form([
                Forms\Components\RichEditor::make('message')
                    ->label('پاسخ شما')
                    ->required()
                    ->maxLength(10000)
                    ->placeholder('پاسخ خود را اینجا بنویسید...')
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
                    ]),

                Forms\Components\FileUpload::make('attachments')
                    ->label('فایل‌های پیوست')
                    ->multiple()
                    ->directory('ticket-reply-attachments')
                    ->maxFiles(3)
                    ->maxSize(5120)
                    ->acceptedFileTypes(['image/*', 'application/pdf', '.doc', '.docx', '.txt'])
                    ->downloadable()
                    ->previewable(false)
                    ->helperText('حداکثر 3 فایل با حجم کل 5 مگابایت'),

                Forms\Components\Toggle::make('is_internal')
                    ->label('یادداشت داخلی')
                    ->helperText('این پاسخ فقط برای کارکنان قابل مشاهده خواهد بود')
                    ->visible(fn() => $isAdmin)
                    ->columnSpanFull(),

                Forms\Components\Select::make('status')
                    ->label('به‌روزرسانی وضعیت تیکت')
                    ->options([
                        'open' => 'باز',
                        'in_progress' => 'در حال بررسی',
                        'pending' => 'در انتظار',
                        'on_hold' => 'معلق',
                        'resolved' => 'حل شده',
                        'closed' => 'بسته شده',
                    ])
                    ->placeholder('بدون تغییر')
                    ->visible(fn() => $isAdmin)
                    ->native(false),
            ])
            ->action(function (array $data) use ($user, $isAdmin) {
                // Create reply/message
                $messageType = $isAdmin ? 'admin' : 'user';

                // Try different relationship names and create method
                try {
                    if (method_exists($this->record, 'addMessage')) {
                        $this->record->addMessage(
                            $data['message'],
                            $data['attachments'] ?? [],
                            $messageType,
                            $data['is_internal'] ?? false
                        );
                    } elseif ($this->record->messages()) {
                        // Use messages relationship
                        $this->record->messages()->create([
                            'user_id' => $user->id,
                            'message' => $data['message'],
                            'attachments' => $data['attachments'] ?? null,
                            'is_internal' => $data['is_internal'] ?? false,
                            'message_type' => $messageType,
                        ]);
                    } elseif ($this->record->replies()) {
                        // Use replies relationship
                        $this->record->replies()->create([
                            'user_id' => $user->id,
                            'message' => $data['message'],
                            'attachments' => $data['attachments'] ?? null,
                            'is_internal' => $data['is_internal'] ?? false,
                            'message_type' => $messageType,
                        ]);
                    } else {
                        // Create manually
                        $messageClass = class_exists('App\Models\TicketMessage') ? 'App\Models\TicketMessage' : 'App\Models\TicketReply';
                        $messageClass::create([
                            'ticket_id' => $this->record->id,
                            'user_id' => $user->id,
                            'message' => $data['message'],
                            'attachments' => $data['attachments'] ?? null,
                            'is_internal' => $data['is_internal'] ?? false,
                            'message_type' => $messageType,
                        ]);
                    }
                } catch (\Exception $e) {
                    Notification::make()
                        ->title('خطا در ارسال پاسخ')
                        ->body('خطا: ' . $e->getMessage())
                        ->danger()
                        ->send();
                    return;
                }

                // Update ticket status if provided
                if (!empty($data['status'])) {
                    if (method_exists($this->record, 'changeStatus')) {
                        $this->record->changeStatus($data['status']);
                    } else {
                        $this->record->update(['status' => $data['status']]);
                    }
                }

                // Mark messages as read if admin is replying
                if ($messageType === 'admin' && method_exists($this->record, 'markMessagesAsRead')) {
                    $this->record->markMessagesAsRead('user');
                }

                Notification::make()
                    ->title('پاسخ با موفقیت ارسال شد')
                    ->body('پاسخ شما به تیکت اضافه شد')
                    ->success()
                    ->send();

                // Refresh the page to show new reply
                $this->redirect(TicketResource::getUrl('view', ['record' => $this->record->getKey()]));
            });

        return $actions;
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                // Ticket Information Section
                Infolists\Components\Section::make('اطلاعات تیکت')
                    ->icon('heroicon-o-ticket')
                    ->schema([
                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('ticket_number')
                                    ->label('شماره تیکت')
                                    ->badge()
                                    ->color('primary')
                                    ->prefix('#')
                                    ->copyable()
                                    ->weight(FontWeight::Bold),

                                Infolists\Components\TextEntry::make('status')
                                    ->label('وضعیت')
                                    ->badge()
                                    ->color(fn($record) => $record->status_color ?? match ($record->status) {
                                        'open' => 'info',
                                        'in_progress' => 'warning',
                                        'pending' => 'warning',
                                        'on_hold' => 'gray',
                                        'resolved' => 'success',
                                        'closed' => 'gray',
                                        default => 'gray',
                                    })
                                    ->formatStateUsing(fn(string $state) => match ($state) {
                                        'open' => 'باز',
                                        'in_progress' => 'در حال بررسی',
                                        'pending' => 'در انتظار',
                                        'on_hold' => 'معلق',
                                        'resolved' => 'حل شده',
                                        'closed' => 'بسته شده',
                                        default => 'نامشخص'
                                    }),

                                Infolists\Components\TextEntry::make('priority')
                                    ->label('اولویت')
                                    ->badge()
                                    ->color(fn($record) => $record->priority_color ?? match ($record->priority) {
                                        'low' => 'success',
                                        'medium' => 'warning',
                                        'high' => 'danger',
                                        'urgent' => 'danger',
                                        default => 'gray',
                                    })
                                    ->formatStateUsing(fn(string $state) => match ($state) {
                                        'low' => 'کم',
                                        'medium' => 'متوسط',
                                        'high' => 'زیاد',
                                        'urgent' => 'فوری',
                                        default => 'نامشخص'
                                    }),
                            ]),

                        Infolists\Components\TextEntry::make('title')
                            ->label('عنوان')
                            ->weight(FontWeight::Bold)
                            ->size(Infolists\Components\TextEntry\TextEntrySize::Large),

                        Infolists\Components\TextEntry::make('description')
                            ->label('توضیحات')
                            ->html()
                            ->prose()
                            ->columnSpanFull(),

                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('user.name')
                                    ->label('ایجاد شده توسط')
                                    ->icon('heroicon-o-user')
                                    ->weight(FontWeight::Medium),

                                Infolists\Components\TextEntry::make('assignedUser.name')
                                    ->label('تخصیص داده شده به')
                                    ->icon('heroicon-o-user-circle')
                                    ->placeholder('تخصیص نشده')
                                    ->weight(FontWeight::Medium),
                            ]),

                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('department.name')
                                    ->label('دپارتمان')
                                    ->icon('heroicon-o-building-office')
                                    ->badge()
                                    ->color(fn($record) => $record->department->color ?? 'gray'),

                                Infolists\Components\TextEntry::make('created_at')
                                    ->label('تاریخ ایجاد')

                                    ->jalaliDateTime('Y/m/d H:i')
                                    ->icon('heroicon-o-clock'),
                            ]),

                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('last_message_at')
                                    ->label('آخرین پیام')
                                    ->since()
                                    ->icon('heroicon-o-chat-bubble-left-right')
                                    ->placeholder('هیچ پیامی وجود ندارد'),

                                Infolists\Components\TextEntry::make('replies_count')
                                    ->label('تعداد پاسخ‌ها')
                                    ->badge()
                                    ->color('info')
                                    ->state(function ($record) {
                                        // Try different ways to count messages/replies
                                        try {
                                            if (method_exists($record, 'messages') && $record->messages()) {
                                                return $record->messages()->count();
                                            } elseif (method_exists($record, 'replies') && $record->replies()) {
                                                return $record->replies()->count();
                                            }
                                        } catch (\Exception $e) {
                                            // Fallback to manual count
                                            $messageClass = class_exists('App\Models\TicketMessage') ? 'App\Models\TicketMessage' : 'App\Models\TicketReply';
                                            if (class_exists($messageClass)) {
                                                return $messageClass::where('ticket_id', $record->id)->count();
                                            }
                                        }
                                        return 0;
                                    }),
                            ]),
                    ]),

                // Messages/Replies Section with custom view
                Infolists\Components\Section::make('پیام‌ها و پاسخ‌ها')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->schema([
                        Infolists\Components\ViewEntry::make('ticket_replies')
                            ->view('filament.resources.tickets.ticket-replies')
                            //C:\laragon\www\cppo\resources\views\filament\resources\tickets\ticket-replies.blade.php
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),

                // Transfer History Section
                Infolists\Components\Section::make('تاریخچه انتقال')
                    ->icon('heroicon-o-arrow-right-circle')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('transfers')
                            ->schema([
                                Infolists\Components\Grid::make(1)
                                    ->schema([
                                        Infolists\Components\Group::make([
                                            Infolists\Components\TextEntry::make('fromUser.name')
                                                ->label('از طرف')
                                                ->icon('heroicon-o-user')
                                                ->weight(FontWeight::Medium),

                                            Infolists\Components\TextEntry::make('toUser.name')
                                                ->label('به')
                                                ->icon('heroicon-o-user')
                                                ->weight(FontWeight::Medium),

                                            Infolists\Components\TextEntry::make('created_at')
                                                ->label('تاریخ')
                                                ->jalaliDateTime('Y/m/d H:i')

                                                ->icon('heroicon-o-clock'),
                                        ])->columns(3),

                                        Infolists\Components\TextEntry::make('reason')
                                            ->label('دلیل انتقال')
                                            ->placeholder('دلیلی ارائه نشده')
                                            ->columnSpanFull(),
                                    ])
                            ])
                            ->contained(false),
                    ])
                    ->visible(function () {
                        try {
                            return $this->record->transfers()->exists();
                        } catch (\Exception $e) {
                            return false;
                        }
                    })
                    ->collapsible()
                    ->collapsed(),

                // Attachments Section
                Infolists\Components\Section::make('فایل‌های پیوست')
                    ->icon('heroicon-o-paper-clip')
                    ->schema([
                        Infolists\Components\TextEntry::make('attachments')
                            ->label('')
                            ->listWithLineBreaks()
                            ->limitList(5)
                            ->columnSpanFull()
                            ->formatStateUsing(function ($state) {
                                if (empty($state)) return 'هیچ فایل پیوستی وجود ندارد';

                                $files = is_string($state) ? json_decode($state, true) : $state;
                                if (!is_array($files)) return 'هیچ فایل پیوستی وجود ندارد';

                                return collect($files)->map(function ($file) {
                                    $fileName = is_array($file) ? ($file['name'] ?? basename($file['path'] ?? $file)) : basename($file);
                                    $filePath = is_array($file) ? ($file['path'] ?? $file) : $file;
                                    return '<a href="' . asset('storage/' . $filePath) . '" target="_blank" class="text-primary-600 hover:text-primary-900">' . $fileName . '</a>';
                                })->join('<br>');
                            })
                            ->html(),
                    ])
                    ->visible(fn() => !empty($this->record->attachments))
                    ->collapsible()
                    ->collapsed(),
            ]);
    }

    protected function getViewData(): array
    {
        $user = Auth::user();

        // Mark messages as read for the current user
        if (method_exists($this->record, 'markMessagesAsRead')) {
            $messageType = $user->hasAnyRole(['superadmin', 'admin', 'support']) ? 'user' : 'admin';
            $this->record->markMessagesAsRead($messageType);
        }

        return [
            'ticket' => $this->record->load([
                'department',
                'user',
                'assignedUser',
            ]),
            'canReply' => true,
            'isAdmin' => $user->hasAnyRole(['superadmin', 'admin', 'review', 'broker']),
        ];
    }
}
