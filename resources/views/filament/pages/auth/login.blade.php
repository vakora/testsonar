<div class="filament-login-page">
    {{-- You might want to include Filament's layout or structure here --}}
    {{-- For simplicity, let's assume you have a basic layout --}}

    <div class="filament-forms-component p-6 md:px-9 md:py-12 space-y-6 bg-white/50 backdrop-blur-xl rounded-xl shadow-2xl">
        <div class="flex justify-center">
            {{-- You can add your logo here --}}
            {{-- <x-filament::brand /> --}}
        </div>

        <h2 class="text-2xl font-bold tracking-tight text-center">
            {{ __('system.login.title') }}
        </h2>

        {{-- The form itself --}}
        <form wire:submit="authenticate" class="grid gap-y-6">

            {{-- Filament automatically renders the form fields defined in your form() method --}}
            {{ $this->form }}

            {{-- The submit button --}}
            {{-- This button will trigger the authenticate() method --}}
            <x-filament::button type="submit" form="authenticate" class="w-full">
                 <span wire:text="otpSent ? ' {{ __('system.login.verify_otp') }}' : ' {{ __('system.login.send_otp') }}'"></span>
            </x-filament::button>

            {{-- Optional: Add a link to resend OTP if needed --}}
            @if ($otpSent)
                <div class="text-center text-sm text-gray-600">
                    <button type="button" wire:click="resendOtp" class="underline">
                        {{ __('system.login.resend_otp') }}
                    </button>
                </div>
            @endif
        </form>
    </div>
</div>
