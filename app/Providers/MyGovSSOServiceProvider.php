<?php

namespace App\Providers;

use App\Services\MyGovSSOProvider;
use Laravel\Socialite\Two\AbstractProvider;
use Laravel\Socialite\Two\User;
use Illuminate\Support\ServiceProvider;
use Laravel\Socialite\Facades\Socialite;

class MyGovSSOServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Socialite::extend('mygovsso', function ($app) {
            $config = $app['config']['services.mygovsso'];
            return new ServicesMyGovSSOProvider(
                $app['request'],
                $config['client_id'],
                $config['client_secret'],
                $config['redirect']
            );
        });
    }
}

class MyGovSSOProvider extends AbstractProvider
{
    protected function getAuthUrl($state)
    {
        return $this->buildAuthUrlFromBase(
            'https://sso.iran.gov.ir/auth', // Replace with actual MyGov SSO URL
            $state
        );
    }

    protected function getTokenUrl()
    {
        return 'https://sso.iran.gov.ir/token'; // Replace with actual token URL
    }

    protected function getUserByToken($token)
    {
        $response = $this->getHttpClient()->get(
            'https://sso.iran.gov.ir/user', // Replace with actual user info URL
            [
                'headers' => [
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]
        );

        return json_decode($response->getBody(), true);
    }

    protected function mapUserToObject(array $user)
    {
        return (new User)->setRaw($user)->map([
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'] ?? null,
            'avatar' => null,
        ]);
    }
}
