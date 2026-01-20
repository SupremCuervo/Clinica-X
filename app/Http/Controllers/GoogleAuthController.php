<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $user = User::where('email', $googleUser->getEmail())
                ->first();

            if ($user) {
                // Usuario existente - actualizar foto de perfil si viene de Google
                if ($googleUser->getAvatar() && ! $user->profile_image) {
                    $user->profile_image = $googleUser->getAvatar();
                    $user->save();
                }

                Auth::login($user);

                return redirect()->route('visitante');
            }

            // Nuevo usuario - crear cuenta con datos sanitizados
            $user = User::create([
                'name' => trim($googleUser->getName()),
                'email' => trim(strtolower($googleUser->getEmail())),
                'profile_image' => $googleUser->getAvatar(),
                'role' => UserRole::USER,
                'status' => 'active',
                'email_verified_at' => now(),
            ]);

            Auth::login($user);

            return redirect()->route('visitante');
        } catch (\Exception $e) {
            return redirect()->route('login')
                ->with('error', 'Error al autenticar con Google. Por favor, intenta nuevamente.');
        }
    }
}
