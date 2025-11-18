<?php

namespace App\Filament\Pages\Auth;

use Filament\Pages\Auth\Login as BaseLogin;
use Illuminate\Contracts\Support\Htmlable;

class MyGovSSOLogin extends BaseLogin
{
    public function getHeading(): string|Htmlable
    {
        return 'پنل ورود کاربران';
    }

    protected function getFormActions(): array
    {
        return [
            $this->getMyGovSSOAction(),
            ...parent::getFormActions(),
        ];
    }

    protected function getMyGovSSOAction(): \Filament\Actions\Action
    {
        return \Filament\Actions\Action::make('mygovsso')
            ->label('ورود با درگاه ملی دولت')
            ->color('primary')
            ->url(route('auth.mygovsso.redirect'))
            ->icon('heroicon-o-building-office');
    }
    protected function getMyGSB(): \Filament\Actions\Action
    {
        return \Filament\Actions\Action::make('gsblogin')
            ->label('ورود با درگاه GSB')
            ->color('primary')
            ->url(route('auth.mygovsso.redirect'))
            ->icon('heroicon-o-building-office');
    }
}
