<?php
// app/Filament/Company/Resources/TicketResource/Pages/ViewTicket.php

namespace App\Filament\Company\Resources\TicketResource\Pages;

use App\Filament\Company\Resources\TicketResource;
use App\Models\User;
use Filament\Actions;
use Filament\Forms;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Enums\FontWeight;
use Illuminate\Support\Facades\Auth;

class ViewTicket extends ViewRecord
{
    protected static string $resource = TicketResource::class;

    protected function authorizeAccess(): void
    {
        // Only allow viewing own tickets
        $ticket = $this->getRecord();
        $user = Auth::user();

        if ($ticket->user_id !== $user->id) {
            $this->redirect($this->getResource()::getUrl());
            return;
        }
    }

    protected function getHeaderActions(): array
    {
        $user = Auth::user();
        $actions = [];

        // Edit action (only for open tickets)
        if ($this->record->status === 'open') {
            $actions[] = Actions\EditAction::make()
                ->label('ویرایش تیکت')
                ->icon('heroicon-o-pencil')
                ->color('primary');
        }

        // Add Reply action
        $actions[] = Actions\Action::make('reply')
            ->label('افزودن پاسخ')
            ->icon('heroicon-o-chat-bubble-left-right')
            ->color('success')
            ->visible(fn() => !in_array($this->record->status, ['closed']))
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
            ])
            ->action(function (array $data) use ($user) {
                try {
                    // Create reply/message
                    $messageType = 'user';

                    // Try different relationship names and create method
                    if (method_exists($this->record, 'addMessage')) {
                        $this->record->addMessage(
                            $data['message'],
                            $data['attachments'] ?? [],
                            $messageType
                        );
                    } elseif (method_exists($this->record, 'messages')) {
                        // Use messages relationship
                        $this->record->messages()->create([
                            'user_id' => $user->id,
                            'message' => $data['message'],
                            'attachments' => $data['attachments'] ?? null,
                            'is_internal' => false,
                            'message_type' => $messageType,
                        ]);
                    } elseif (method_exists($this->record, 'replies')) {
                        // Use replies relationship
                        $this->record->replies()->create([
                            'user_id' => $user->id,
                            'message' => $data['message'],
                            'attachments' => $data['attachments'] ?? null,
                            'is_internal' => false,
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
                            'is_internal' => false,
                            'message_type' => $messageType,
                        ]);
                    }

                    // Update last message timestamp
                    $this->record->update([
                        'last_message_at' => now(),
                        'last_user_reply_at' => now(),
                    ]);

                    // If ticket was resolved, change status back to in_progress
                    if ($this->record->status === 'resolved') {
                        $this->record->update(['status' => 'in_progress']);
                    }

                    Notification::make()
                        ->title('پاسخ با موفقیت ارسال شد')
                        ->body('پاسخ شما به تیکت اضافه شد و کارشناسان ما در اسرع وقت پاسخ خواهند داد.')
                        ->success()
                        ->duration(5000)
                        ->send();

                    // Refresh the page to show new reply
                    $this->redirect($this->getUrl());
                } catch (\Exception $e) {
                    Notification::make()
                        ->title('خطا در ارسال پاسخ')
                        ->body('خطا: ' . $e->getMessage())
                        ->danger()
                        ->send();
                }
            });

        // Close ticket action
        if (in_array($this->record->status, ['resolved'])) {
            $actions[] = Actions\Action::make('close_ticket')
                ->label('بستن تیکت')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('بستن تیکت')
                ->modalDescription('آیا از بستن این تیکت اطمینان دارید؟ پس از بستن، امکان ارسال پاسخ وجود نخواهد داشت.')
                ->modalSubmitActionLabel('بله، ببند')
                ->modalCancelActionLabel('انصراف')
                ->action(function () {
                    $this->record->update([
                        'status' => 'closed',
                        'closed_at' => now(),
                    ]);

                    Notification::make()
                        ->title('تیکت بسته شد')
                        ->body('تیکت شما با موفقیت بسته شد.')
                        ->success()
                        ->send();

                    $this->redirect($this->getUrl());
                });
        }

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
                                    ->color(fn($record) => match ($record->status) {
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
                                    ->color(fn($record) => match ($record->priority) {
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
                            ->label('شرح مسئله')
                            ->html()
                            ->prose()
                            ->columnSpanFull(),

                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('department.name')
                                    ->label('دپارتمان')
                                    ->icon('heroicon-o-building-office')
                                    ->badge()
                                    ->color('gray'),

                                Infolists\Components\TextEntry::make('assignedUser.name')
                                    ->label('تخصیص داده شده به')
                                    ->icon('heroicon-o-user-circle')
                                    ->placeholder('در حال تخصیص...')
                                    ->weight(FontWeight::Medium),
                            ]),

                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('created_at')
                                    ->label('تاریخ ایجاد')
                                    ->dateTime('Y/m/d H:i')
                                    ->icon('heroicon-o-clock'),

                                Infolists\Components\TextEntry::make('last_message_at')
                                    ->label('آخرین پیام')
                                    ->since()
                                    ->icon('heroicon-o-chat-bubble-left-right')
                                    ->placeholder('هیچ پیامی وجود ندارد'),
                            ]),

                        Infolists\Components\TextEntry::make('replies_count')
                            ->label('تعداد پاسخ‌ها')
                            ->badge()
                            ->color('info')
                            ->icon('heroicon-o-chat-bubble-left')
                            ->state(function ($record) {
                                // Try different ways to count messages/replies
                                try {
                                    if (method_exists($record, 'messages')) {
                                        return $record->messages()->count();
                                    } elseif (method_exists($record, 'replies')) {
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

                // Status Information Section
                Infolists\Components\Section::make('وضعیت تیکت')
                    ->icon('heroicon-o-information-circle')
                    ->schema([
                        Infolists\Components\Grid::make(1)
                            ->schema([
                                Infolists\Components\ViewEntry::make('status_info')
                                    ->view('filament.company.ticket-status-info')
                                    ->columnSpanFull(),
                            ]),
                    ])
                    ->collapsible()
                    ->collapsed(fn() => $this->record->status === 'open'),

                // Messages/Replies Section with custom view
                Infolists\Components\Section::make('گفتگو و پاسخ‌ها')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->schema([
                        Infolists\Components\ViewEntry::make('ticket_messages')
                            ->view('filament.company.ticket-messages')
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),

                // Attachments Section
                Infolists\Components\Section::make('فایل‌های پیوست اولیه')
                    ->icon('heroicon-o-paper-clip')
                    ->schema([
                        Infolists\Components\TextEntry::make('attachments')
                            ->label('')
                            ->listWithLineBreaks()
                            ->limitList(10)
                            ->columnSpanFull()
                            ->formatStateUsing(function ($state) {
                                if (empty($state)) return 'هیچ فایل پیوستی وجود ندارد';

                                $files = is_string($state) ? json_decode($state, true) : $state;
                                if (!is_array($files)) return 'هیچ فایل پیوستی وجود ندارد';

                                return collect($files)->map(function ($file) {
                                    $fileName = is_array($file) ? ($file['name'] ?? basename($file['path'] ?? $file)) : basename($file);
                                    $filePath = is_array($file) ? ($file['path'] ?? $file) : $file;
                                    return '<a href="' . asset('storage/' . $filePath) . '" target="_blank" class="font-medium text-primary-600 hover:text-primary-900">' . $fileName . '</a>';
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
            $this->record->markMessagesAsRead('admin');
        }

        return [
            'ticket' => $this->record->load([
                'department',
                'user',
                'assignedUser',
            ]),
            'canReply' => !in_array($this->record->status, ['closed']),
            'isOwner' => $this->record->user_id === $user->id,
        ];
    }
}
