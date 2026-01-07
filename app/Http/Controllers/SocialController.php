<?php

namespace App\Http\Controllers;

use App\Models\User;
use Firebase\JWT\JWT;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialController extends Controller
{
    public function providerRedirect($provider)
    {
        if ($provider === 'apple') {
            return Socialite::driver($provider)->scopes(['name', 'email'])->redirect();
        }
        return Socialite::driver($provider)->redirect();
    }

    public function providerCallback($provider)
    {
        try {
            $providerUser = Socialite::driver($provider)->user();
            $email = $providerUser->getEmail() ?? $providerUser->user['email'] ?? null;

            // First and Last name extraction logic
            $firstName = null;
            $lastName = null;

            if ($provider === 'google') {
                $firstName = $providerUser->user['given_name'] ?? 'FirstName';
                $lastName = $providerUser->user['family_name'] ?? 'LastName';
            } elseif ($provider === 'apple') {
                // Apple only gives name on first login, fallback if not present
                $firstName = $providerUser->user['name']['firstName'] ?? 'Apple';
                $lastName = $providerUser->user['name']['lastName'] ?? 'User';
            }

            if (!$email) {
                return redirect('/login')->with('error', 'Unable to retrieve email from ' . ucfirst($provider));
            }
            $user = User::updateOrCreate(
                ['email' => $email, 'provider' => $provider],
                [
                    'f_name' => $firstName,
                    'l_name' => $lastName,
                    'image' => $providerUser->getAvatar() ?? null,
                    'provider_id' => $providerUser->getId(),
                    'provider_token' => $providerUser->token ?? null,
                    'provider_refresh_token' => $providerUser->refreshToken ?? null,
                    'password' => Hash::make(Str::random(12)),
                ]
            );

            Auth::login($user);
            return redirect('/dashboard');
        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function generateAppleClientSecret()
    {
        try {
            $keyPath = base_path('AuthKey_DANNYY6J3V.p8');
            $keyID = env('APPLE_KEY_ID');
            $teamID = env('APPLE_TEAM_ID');
            $clientID = env('APPLE_CLIENT_ID');

            $privateKey = file_get_contents($keyPath);

            $now = time();
            $payload = [
                'iss' => $teamID,
                'iat' => $now,
                'exp' => $now + (86400 * 180),
                'aud' => 'https://appleid.apple.com',
                'sub' => $clientID,
            ];

            return JWT::encode($payload, $privateKey, 'ES256', $keyID);
        } catch (\Exception $e) {
            Log::info($e->getMessage());
        }
    }
}
