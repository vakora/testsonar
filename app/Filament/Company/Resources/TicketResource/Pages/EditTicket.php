<?php
// app/Filament/Company/Resources/TicketResource/Pages/EditTicket.php

namespace App\Filament\Company\Resources\TicketResource\Pages;

use App\Filament\Company\Resources\TicketResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class EditTicket extends EditRecord
{
    protected static string $resource = TicketResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('view', ['record' => $this->getRecord()]);
    }

    protected function authorizeAccess(): void
    {
        // Only allow editing if:
        // 1. User owns the ticket
        // 2. Ticket is still open
        $ticket = $this->getRecord();
        $user = Auth::user();

        if ($ticket->user_id !== $user->id) {
            $this->redirect($this->getResource()::getUrl());
            return;
        }

        if (!in_array($ticket->status, ['open'])) {
            Notification::make()
                ->title('خطا در ویرایش')
                ->body('امکان ویرایش تیکت‌های بسته شده وجود ندارد.')
                ->danger()
                ->send();

            $this->redirect($this->getResource()::getUrl('view', ['record' => $ticket]));
            return;
        }
    }

    protected function afterSave(): void
    {
        Notification::make()
            ->title('تیکت با موفقیت به‌روزرسانی شد')
            ->body('تغییرات شما ذخیره شد.')
            ->success()
            ->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make()
                ->label('مشاهده')
                ->icon('heroicon-o-eye'),
            Actions\DeleteAction::make()
                ->label('حذف')
                ->icon('heroicon-o-trash')
                ->visible(fn() => $this->getRecord()->status === 'open')
                ->requiresConfirmation()
                ->modalHeading('حذف تیکت')
                ->modalDescription('آیا از حذف این تیکت اطمینان دارید؟ این عمل قابل بازگشت نیست.')
                ->modalSubmitActionLabel('بله، حذف کن')
                ->modalCancelActionLabel('انصراف'),
        ];
    }

    protected function getFormActions(): array
    {
        return [
            $this->getSaveFormAction()
                ->label('ذخیره تغییرات')
                ->icon('heroicon-o-check'),
            $this->getCancelFormAction()
                ->label('انصراف'),
        ];
    }
}
