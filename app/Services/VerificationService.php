<?php

namespace App\Services;

use App\Mail\VerificationCodeMail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class VerificationService
{
    /**
     * Generate a 6-digit verification code
     */
    public function generateCode(): string
    {
        return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    /**
     * Send verification code to email
     */
    public function sendEmailCode(User $user, string $email): string
    {
        $code = $this->generateCode();
        $expiresAt = now()->addMinutes(15);

        $user->update([
            'email_verification_code' => $code,
            'email_verification_code_expires_at' => $expiresAt,
        ]);

        Mail::to($email)->send(new VerificationCodeMail($code));

        return $code;
    }

    /**
     * Send verification code to phone (prepared for future SMS implementation)
     */
    public function sendPhoneCode(User $user, string $phone): string
    {
        $code = $this->generateCode();
        $expiresAt = now()->addMinutes(15);

        $user->update([
            'phone_verification_code' => $code,
            'phone_verification_code_expires_at' => $expiresAt,
        ]);

        // TODO: Implementar envío de SMS cuando se tenga servicio
        // Por ahora solo guardamos el código

        return $code;
    }

    /**
     * Verify code for email or phone
     */
    public function verifyCode(User $user, string $code, string $type): bool
    {
        $codeField = $type === 'email' ? 'email_verification_code' : 'phone_verification_code';
        $expiresField = $type === 'email' ? 'email_verification_code_expires_at' : 'phone_verification_code_expires_at';

        if ($code !== $user->$codeField) {
            return false;
        }

        if ($this->isCodeExpired($user->$expiresField)) {
            return false;
        }

        // Clear the code after successful verification
        $user->update([
            $codeField => null,
            $expiresField => null,
        ]);

        return true;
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
