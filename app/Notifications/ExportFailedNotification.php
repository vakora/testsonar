<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Filament\Actions\Exports\Models\Export;
use Filament\Notifications\Notification as FilamentNotification;

class ExportFailedNotification extends Notification
{
    use Queueable;

    public function __construct(
        private Export $export,
        private \Throwable $exception
    ) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return FilamentNotification::make()
            ->title('خطا در خروجی داده‌ها')
            ->body('خروجی شرکت‌ها با خطا مواجه شد: ' . $this->exception->getMessage())
            ->danger()
            ->icon('heroicon-o-exclamation-triangle')
            ->actions([
                \Filament\Notifications\Actions\Action::make('retry')
                    ->label('تلاش مجدد')
                    ->url(route('filament.admin.resources.companies.index'))
                    ->button(),
                \Filament\Notifications\Actions\Action::make('support')
                    ->label('تماس با پشتیبانی')
                    ->url('#')
                    ->button()
                    ->color('gray'),
            ])
            ->getDatabaseMessage();
    }
}
