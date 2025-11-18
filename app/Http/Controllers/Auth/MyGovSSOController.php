<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class MyGovSSOController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('mygovsso')
            ->with(['state' => Str::random(40)]) // As per document requirement
            ->redirect();
    }

    public function callback()
    {
        try {
            $ssoUser = Socialite::driver('mygovsso')->user();

            // Find or create user with company role
            $user = User::updateOrCreate(
                ['sso_id' => $ssoUser->getId()],
                [
                    'name' => $ssoUser->getName(),
                    'email' => $ssoUser->getEmail() ?? $ssoUser->getId() . '@company.local',
                    'email_verified_at' => now(),
                    'password' => bcrypt(Str::random(32)), // Random password since SSO handles auth
                ]
            );

            // Assign company role
            $user->assignRole('company');

            // Additional company information from MyGov SSO
            if ($companyInfo = $this->getCompanyInfo($ssoUser->token)) {
                $user->update([
                    'company_name' => $companyInfo['company_name'] ?? null,
                    'company_registration_number' => $companyInfo['registration_number'] ?? null,
                    // Add other company-specific fields
                ]);
            }

            Auth::login($user, true);

            return redirect()->intended('/admin'); // Redirect to Filament panel

        } catch (\Exception $e) {
            return redirect('/admin/login')->withErrors(['error' => 'SSO authentication failed']);
        }
    }

    private function getCompanyInfo($token)
    {
        // Call the company information service mentioned in the document
        // This would be a separate API call to get legal entity details
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
            ])->get('https://sso.iran.gov.ir/company-info'); // Replace with actual URL

            return $response->json();
        } catch (\Exception $e) {
            return null;
        }
    }
}
