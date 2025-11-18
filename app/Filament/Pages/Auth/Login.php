<?php

namespace App\Filament\Pages\Auth;


use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Auth\Login as BaseLogin;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Services\KavenegarService;
use Filament\Forms\Components\Checkbox;
use Illuminate\Validation\ValidationException;
use Filament\Http\Responses\Auth\Contracts\LoginResponse; // Import LoginResponse
use Illuminate\Support\Facades\Log;

class Login extends BaseLogin
{
    public string $mobile = '';
    public ?string $otp = null;
    public bool $otpSent = false;
    public bool $remember = false;

    protected KavenegarService $kavenegarService;
    protected static string $view = 'filament.pages.auth.login';

    public function boot(KavenegarService $kavenegarService)
    {
        $this->kavenegarService = $kavenegarService;
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('mobile')
                    ->label(__('system.login.mobile'))
                    ->required()
                    ->tel()
                    ->autocomplete()
                    ->autofocus()
                    ->extraInputAttributes(['tabindex' => '1']),
                // Rely on the 'visible' closure and Livewire property
                TextInput::make('otp')
                    ->label(__('system.login.otp'))
                    // Use the visible closure tied to the Livewire property
                    ->visible(fn() => $this->otpSent)
                    ->required(fn() => $this->otpSent) // Also make it required only when visible
                    ->numeric()
                    ->minLength(6)
                    ->maxLength(6)
                    ->extraInputAttributes(['tabindex' => '2']),
                Checkbox::make('remember')
                    ->label(__('system.login.remember')),
            ]);
    }

    // Update the return type to match Filament's requirement
    public function authenticate(): ?LoginResponse
    {
        try {
            $data = $this->form->getState();

            if (!$this->otpSent) {
                // Step 1: User submits mobile number, send OTP
                $user = User::where('mobile', $data['mobile'])->first();

                if (!$user) {
                    throw ValidationException::withMessages([
                        'data.mobile' => __('system.login.not_registered'),
                    ]);
                }


                // Check admin roles here before sending OTP
                if (!$user->hasRole('superadmin') && !$user->hasRole('admin')) {
                    throw ValidationException::withMessages([
                        'data.mobile' => __('دسترسی شما به این بخش ممکن نمی باشد.'),
                    ]);
                }


                $otp = $user->generateOtp();

                // Send OTP using Kavenegar service
                $this->kavenegarService->sendOtp($user->mobile, $otp);

                // Update the Livewire component's state
                $this->otpSent = true;

                // Filament's form rendering will pick up this state change
                // and re-evaluate the 'visible' closure for the OTP field
                // on the next render.

                Notification::make()
                    ->success()
                    ->title(__('system.login.otp_sent_title'))
                    ->body(__('system.login.otp_sent_desc'))
                    ->send();

                // No response needed yet, still on the login page
                return null;
            } else {
                // Step 2: User submits mobile number and OTP, verify OTP
                $user = User::where('mobile', $data['mobile'])->first();

                if (!$user || !$user->verifyOtp($data['otp'])) {
                    throw ValidationException::withMessages([
                        'data.otp' => __('Invalid or expired OTP.'),
                    ]);
                }

                // OTP is valid, log the user in
                Auth::login($user, (bool) $this->remember);

                $user->clearOtp(); // Clear the OTP after successful login

                // Return a Filament LoginResponse to redirect after successful authentication
                return app(LoginResponse::class);
            }
        } catch (ValidationException $e) {
            Notification::make()
                ->danger()
                ->title(__('system.login.auth_failed'))
                ->body($e->getMessage())
                ->send();
            return null; // Stay on the login page
        } catch (\Exception $e) {
            Notification::make()
                ->danger()
                ->title(__('system.login.something_wrong'))
                ->body(__('system.login.something_wrong_desc'))
                ->send();
            Log::error('Login error: ' . $e->getMessage());
            return null; // Stay on the login page
        }
    }

    protected function throwFailureValidationException(): never
    {
        // Override to prevent default Filament validation exceptions
        throw ValidationException::withMessages([
            'data.mobile' => __('Invalid credentials'), // Generic message
        ]);
    }
}
