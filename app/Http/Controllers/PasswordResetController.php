<?php

namespace App\Http\Controllers;

use App\Http\Requests\PasswordResetRequest;
use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\VerifyResetCodeRequest;
use App\Models\User;
use App\Services\PasswordResetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function __construct(
        private PasswordResetService $passwordResetService
    ) {}

    /**
     * Show the form to request password reset
     */
    public function showRequestForm(): View
    {
        return view('password-reset.request');
    }

    /**
     * Send password reset code to email
     *
     * Security: Always show the same message to prevent email enumeration attacks
     */
    public function sendCode(PasswordResetRequest $request): RedirectResponse
    {
        $email = trim(strtolower($request->email));
        $user = User::where('email', $email)->first();

        // Solo enviar código si el usuario existe, pero siempre mostrar el mismo mensaje
        if ($user) {
            $this->passwordResetService->sendResetCode($user, $email);
        }

        // Siempre mostrar el mismo mensaje para no revelar si el correo existe o no
        return redirect()->route('password.reset.verify')
            ->with('success', 'Si el correo electrónico está registrado, recibirás un código de recuperación.')
            ->with('email', $email);
    }

    /**
     * Show the form to verify reset code
     */
    public function showVerifyForm(): View
    {
        $email = session('email');

        if (! $email) {
            return redirect()->route('password.reset.request')
                ->with('error', 'Por favor, solicita un código de recuperación primero.');
        }

        return view('password-reset.verify', ['email' => $email]);
    }

    /**
     * Verify reset code and show password reset form
     *
     * Security: Always show the same error message to prevent enumeration
     */
    public function verifyCode(VerifyResetCodeRequest $request): RedirectResponse|View
    {
        $email = trim(strtolower($request->email));
        $code = $request->code;
        $user = User::where('email', $email)->first();

        // Si el usuario no existe o el código es incorrecto, mostrar el mismo mensaje
        if (! $user || ! $this->passwordResetService->verifyCode($user, $code)) {
            return back()->withErrors([
                'code' => 'El código ingresado es incorrecto o ha expirado. Por favor, verifica el código o solicita uno nuevo.',
            ])->withInput(['email' => $email]);
        }

        // Store email and code in session for password reset
        session([
            'password_reset_email' => $email,
            'password_reset_code' => $code,
        ]);

        return view('password-reset.reset', [
            'email' => $email,
            'code' => $code,
        ]);
    }

    /**
     * Update password after code verification
     *
     * Security: Always show the same error message to prevent enumeration
     */
    public function resetPassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $email = trim(strtolower($request->email));
        $code = $request->code;
        $user = User::where('email', $email)->first();

        // Si el usuario no existe o el código es incorrecto, mostrar el mismo mensaje
        if (! $user || ! $this->passwordResetService->verifyCode($user, $code)) {
            return back()->withErrors([
                'code' => 'El código ingresado es incorrecto o ha expirado. Por favor, verifica el código o solicita uno nuevo.',
            ])->withInput(['email' => $email]);
        }

        // Update password
        $user->update([
            'password' => $request->password,
        ]);

        // Clear reset code
        $this->passwordResetService->clearCode($user);

        // Clear session
        session()->forget(['password_reset_email', 'password_reset_code', 'email']);

        return redirect()->route('login')
            ->with('success', 'Tu contraseña ha sido actualizada exitosamente. Ahora puedes iniciar sesión.');
    }
}
