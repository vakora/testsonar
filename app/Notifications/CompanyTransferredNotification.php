<?php

namespace App\Notifications;

use App\Models\Company;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\DatabaseMessage;
use Illuminate\Notifications\Notification;
use Filament\Notifications\Notification as FilamentNotification;

class CompanyTransferredNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Company $company,
        public User $fromUser,
        public ?string $notes = null
    ) {}

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the database representation of the notification.
     */
    public function toDatabase(object $notifiable): array
    {
        $userRole = '';
        if ($notifiable->isBrokerUser()) {
            $userRole = __('broker.labels.singular');
        } elseif ($notifiable->isReviewer()) {
            $userRole = __('revieweruser.labels.singular');
        }

        return [
            'title' => __('notifications.company_transferred.title'),
            'body' => __('notifications.company_transferred.body', [
                'company_name' => $this->company->company_name,
                'from_user' => $this->fromUser->name,
                'role' => $userRole
            ]),
            'icon' => 'heroicon-o-building-office',
            'iconColor' => 'info',
            'actions' => [
                [
                    'label' => __('notifications.company_transferred.view_company'),
                    'url' => url("/admin/companies/{$this->company->id}"),
                    'color' => 'primary',
                ]
            ],
            'data' => [
                'company_id' => $this->company->id,
                'company_name' => $this->company->company_name,
                'from_user_id' => $this->fromUser->id,
                'from_user_name' => $this->fromUser->name,
                'notes' => $this->notes,
                'conference_name' => $this->company->conference?->name,
                'transfer_date' => now()->toDateTimeString(),
            ]
        ];
    }

    /**
     * Get the Filament notification instance for real-time display
     */
    public function toFilament(object $notifiable): FilamentNotification
    {
        $userRole = '';
        if ($notifiable->isBrokerUser()) {
            $userRole = __('broker.labels.singular');
        } elseif ($notifiable->isReviewer()) {
            $userRole = __('revieweruser.labels.singular');
        }

        return FilamentNotification::make()
            ->title(__('notifications.company_transferred.title'))
            ->body(__('notifications.company_transferred.body', [
                'company_name' => $this->company->company_name,
                'from_user' => $this->fromUser->name,
                'role' => $userRole
            ]))
            ->icon('heroicon-o-building-office')
            ->iconColor('info')
            ->actions([
                \Filament\Notifications\Actions\Action::make('view')
                    ->label(__('notifications.company_transferred.view_company'))
                    ->url(url("/admin/companies/{$this->company->id}"))
                    ->button()
            ])
            ->persistent(); // Keep notification visible until user dismisses it
    }
}
