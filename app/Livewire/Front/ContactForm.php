<?php

namespace App\Livewire\Front;

use App\Models\Contact;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Livewire\Component;

class ContactForm extends Component implements HasForms
{
    use InteractsWithForms;

    public $full_name = '';
    public $mobile = '';
    public $email = '';
    public $subject = '';
    public $message = '';
    public $success = false;

    public function mount(): void
    {
        $this->form->fill();
    }

    protected function getFormSchema(): array
    {
        return [
            Forms\Components\Section::make()
                ->schema([
                    Forms\Components\TextInput::make('full_name')
                        ->required()
                        ->maxLength(255)
                        ->placeholder('Your Full Name'),
                    Forms\Components\TextInput::make('mobile')
                        ->required()
                        ->tel()
                        ->maxLength(255)
                        ->placeholder('Your Mobile Number'),
                    Forms\Components\TextInput::make('email')
                        ->email()
                        ->required()
                        ->maxLength(255)
                        ->placeholder('Your Email Address'),
                    Forms\Components\TextInput::make('subject')
                        ->required()
                        ->maxLength(255)
                        ->placeholder('Subject'),
                    Forms\Components\Textarea::make('message')
                        ->required()
                        ->rows(5)
                        ->placeholder('Your Message'),
                ])
                ->extraAttributes(['class' => 'input-contact-us'])
                ->columnSpan('full')
                ->columns(1),
        ];
    }

    public function submit()
    {
        $data = $this->form->getState();

        Contact::create($data);

        $this->form->fill();

        $this->dispatch('contact-form-submitted');

        $this->success = true;
        Notification::make()
            ->title('Message sent successfully!')
            ->body('Thank you for contacting us. We will get back to you soon.')
            ->success()
            ->persistent()
            ->send();
    }

    public function render()
    {
        return view('livewire.front.page.contact-form');
    }
}
