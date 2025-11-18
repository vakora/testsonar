<?php
// app/Filament/Company/Resources/TicketResource/Pages/CreateTicket.php

namespace App\Filament\Company\Resources\TicketResource\Pages;

use App\Filament\Company\Resources\TicketResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class CreateTicket extends CreateRecord
{
    protected static string $resource = TicketResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('view', ['record' => $this->getRecord()]);
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (empty($data['department_id'])) {
            $data['department_id'] = 1;
        }
        // Set the current user as the ticket creator
        $data['user_id'] = Auth::id();

        // Generate ticket number
        $data['ticket_number'] = $this->generateTicketNumber();

        // Set default status
        $data['status'] = 'open';

        return $data;
    }

    protected function afterCreate(): void
    {
        Notification::make()
            ->title('تیکت با موفقیت ایجاد شد')
            ->body('تیکت شما با شماره #' . $this->getRecord()->ticket_number . ' ثبت شد و به زودی پاسخ داده خواهد شد.')
            ->success()
            ->duration(5000)
            ->send();
    }
    protected function beforeCreate(): void {}

    protected function generateTicketNumber(): string
    {
        // Generate a unique ticket number
        $prefix = 'TK';
        $timestamp = now()->format('ymd');

        // Get the last ticket number for today
        $lastTicket = static::getResource()::getModel()::whereDate('created_at', today())
            ->orderBy('id', 'desc')
            ->first();

        if ($lastTicket && $lastTicket->ticket_number) {
            // Extract the sequence number from the last ticket
            $lastNumber = (int) substr($lastTicket->ticket_number, -4);
            $sequence = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $sequence = '0001';
        }

        return $prefix . $timestamp . $sequence;
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('back')
                ->label('بازگشت')
                ->url($this->getResource()::getUrl())
                ->icon('heroicon-o-arrow-left')
                ->color('gray'),
        ];
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()
                ->label('ثبت تیکت')
                ->icon('heroicon-o-paper-airplane'),
            $this->getCancelFormAction()
                ->label('انصراف'),
        ];
    }
}
