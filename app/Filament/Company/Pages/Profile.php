<?php

namespace App\Filament\Company\Pages;

use Filament\Pages\Page;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Actions\Action;
use Filament\Support\Exceptions\Halt;
use Illuminate\Support\Facades\Auth;

class Profile extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-user';
    protected static string $view = 'filament.company.pages.profile';
    protected static ?string $title = 'پروفایل کاربری';
    protected static bool $shouldRegisterNavigation = false;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(Auth::user()->toArray());
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->label('نام')
                    ->required(),
                TextInput::make('email')
                    ->label('ایمیل')
                    ->email()
                    ->required(),
                TextInput::make('nationalId')
                    ->label('کد ملی')
                    ->disabled(),
                FileUpload::make('avatar')
                    ->label('تصویر پروفایل')
                    ->image()
                    ->directory('avatars'),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('ذخیره')
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        try {
            $data = $this->form->getState();
            Auth::user()->update($data);

            $this->getSavedNotification()->send();
        } catch (Halt $exception) {
            return;
        }
    }

    protected function getSavedNotification(): \Filament\Notifications\Notification
    {
        return \Filament\Notifications\Notification::make()
            ->success()
            ->title('ذخیره شد')
            ->body('اطلاعات پروفایل با موفقیت به‌روزرسانی شد.');
    }
}
