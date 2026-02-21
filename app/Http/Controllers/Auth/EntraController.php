<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class EntraController extends Controller
{
    public function redirect()
    {
        $this->ensureConfigured();

        return Socialite::driver('microsoft')->redirect();
    }

    public function callback()
    {
        $this->ensureConfigured();

        $entraUser = Socialite::driver('microsoft')->user();
        $email = $entraUser->getEmail();

        if (! $email) {
            abort(403, 'No email returned from Microsoft Entra.');
        }

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $entraUser->getName() ?? $entraUser->getNickname() ?? 'Entra User',
                'password' => Hash::make(Str::random(40)),
                'role' => 'player',
                'email_verified_at' => now(),
            ]
        );

        Auth::login($user, true);

        return redirect()->route('dashboard');
    }

    private function ensureConfigured(): void
    {
        if (! config('services.microsoft.client_id')) {
            abort(404);
        }
    }
}
