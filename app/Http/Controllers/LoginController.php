<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function show(): View
    {
        return view('Login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        // Sanitizar email antes de autenticar
        $credentials = [
            'email' => trim(strtolower($request->email)),
            'password' => $request->password,
        ];

        // Autenticar usando el guard web (único guard)
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $currentUser = Auth::user();

            // Verificar si el usuario está activo
            if ($currentUser->status !== 'active') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Tu cuenta está desactivada. Por favor, contacta al administrador.',
                ])->onlyInput('email');
            }

            // Solo regenerar la sesión si es el mismo usuario o no hay sesión previa
            // Esto permite que diferentes usuarios mantengan sus sesiones en diferentes pestañas
            // NOTA: Para usar múltiples usuarios simultáneamente en la misma máquina,
            // se recomienda usar diferentes navegadores o perfiles de navegador
            $previousUserId = $request->session()->get('auth.user_id');

            // Si no hay usuario previo o es el mismo usuario, regenerar normalmente
            if (! $previousUserId || $previousUserId === $currentUser->id) {
                $request->session()->regenerate();
            }
            // Si es un usuario diferente, no regenerar para no invalidar la sesión anterior
            // (aunque técnicamente seguirán compartiendo la misma cookie de sesión)

            // Guardar el ID del usuario en la sesión
            $request->session()->put('auth.user_id', $currentUser->id);

            // Redirigir según el rol del usuario
            return match ($currentUser->role->value) {
                'admin' => redirect()->route('administrador'),
                'employee' => redirect()->route('terapeuta'),
                'user' => redirect()->route('visitante'),
                default => redirect()->route('visitante'),
            };
        }

        return back()->withErrors([
            'email' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
        ])->with('show_forgot_password', true)->onlyInput('email');
    }

    public function destroy(): RedirectResponse
    {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login');
    }
}
