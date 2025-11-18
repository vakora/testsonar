<?php

namespace App\Filament\Company\Resources\CompanyResource\Pages;

use AmidEsfahani\FilamentTinyEditor\TinyEditor;
use App\Filament\Company\Resources\CompanyResource;
use App\Models\Company;
use App\Models\Conference;
use App\Models\ProductGroup;
use App\Models\State;
use Filament\Forms;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Wizard\Step;
use Filament\Resources\Pages\CreateRecord;
use Filament\Resources\Pages\CreateRecord\Concerns\HasWizard;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

class CreateCompany extends CreateRecord
{

    protected static string $resource = CompanyResource::class;



    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();
        $data['status'] = 'pending';
        unset($data['terms_accepted']); // Remove checkbox from saved data

        return $data;
    }



    protected function getRedirectUrl(): string
    {
        // Redirect to index page instead of view page
        return $this->getResource()::getUrl('index');
    }


    protected function getCreatedNotificationTitle(): ?string
    {
        return 'شرکت با موفقیت ثبت شد';
    }

    protected function getCreatedNotification(): ?\Filament\Notifications\Notification
    {
        return \Filament\Notifications\Notification::make()
            ->success()
            ->title('شرکت با موفقیت ثبت شد')
            ->body('اطلاعات شرکت شما برای بررسی ارسال شد. نتیجه بررسی از طریق ایمیل اطلاع‌رسانی خواهد شد.')
            ->actions([
                \Filament\Notifications\Actions\Action::make('view')
                    ->label('مشاهده شرکت')
                    ->url($this->getResource()::getUrl('view', ['record' => $this->record]))
                    ->button(),
            ]);
    }
}
