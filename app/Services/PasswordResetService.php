<?php

namespace App\Services;

use App\Mail\PasswordResetCodeMail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\View;

class PasswordResetService
{
    public function __construct(
        private ?ResendMailService $resendMailService = null
    ) {
        // Inicializar ResendMailService si Resend está configurado
        $mailer = config('mail.default') ?? env('MAIL_MAILER', 'log');
        if ($mailer === 'resend' || env('RESEND_KEY')) {
            $this->resendMailService = new ResendMailService;
        }
    }

    /**
     * Generate a 6-digit reset code
     */
    public function generateCode(): string
    {
        return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    /**
     * Send password reset code to email
     */
    public function sendResetCode(User $user, string $email): string
    {
        $code = $this->generateCode();
        $expiresAt = now()->addMinutes(15);

        $user->update([
            'password_reset_code' => $code,
            'password_reset_code_expires_at' => $expiresAt,
        ]);

        // Si Resend está configurado, usar API directa
        if ($this->resendMailService && env('RESEND_KEY')) {
            $htmlContent = View::make('emails.password-reset-code', ['code' => $code])->render();
            $subject = 'Código de Recuperación de Contraseña - Clínica Salud';

            $this->resendMailService->sendEmail($email, $subject, $htmlContent);
        } else {
            // Usar el sistema de Mail estándar de Laravel
            Mail::to($email)->send(new PasswordResetCodeMail($code));
        }

        return $code;
    }

    /**
     * Verify password reset code
     */
    public function verifyCode(User $user, string $code): bool
    {
        if ($code !== $user->password_reset_code) {
            return false;
        }

        if ($this->isCodeExpired($user->password_reset_code_expires_at)) {
            return false;
        }

        return true;
    }

    /**
     * Clear password reset code after successful use
     */
    public function clearCode(User $user): void
    {
        $user->update([
            'password_reset_code' => null,
            'password_reset_code_expires_at' => null,
        ]);
    }

    /**
     * Check if code is expired
     */
    public function isCodeExpired($expiresAt): bool
    {
        if (! $expiresAt) {
            return true;
        }

        return now()->isAfter($expiresAt);
    }
}
