<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ResendMailService
{
    private string $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.resend.key') ?? env('RESEND_KEY');
    }

    /**
     * Send email via Resend API
     */
    public function sendEmail(string $to, string $subject, string $htmlContent, ?string $fromEmail = null, ?string $fromName = null): bool
    {
        if (! $this->apiKey) {
            Log::error('Resend API Key no configurada');

            return false;
        }

        $fromEmail = $fromEmail ?? env('MAIL_FROM_ADDRESS', 'onboarding@resend.dev');
        $fromName = $fromName ?? env('MAIL_FROM_NAME', 'Clínica Salud');

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->apiKey}",
                'Content-Type' => 'application/json',
            ])->post('https://api.resend.com/emails', [
                'from' => "{$fromName} <{$fromEmail}>",
                'to' => [$to],
                'subject' => $subject,
                'html' => $htmlContent,
            ]);

            if ($response->successful()) {
                return true;
            }

            Log::error('Error al enviar correo con Resend', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return false;
        } catch (\Exception $e) {
            Log::error('Excepción al enviar correo con Resend', [
                'message' => $e->getMessage(),
            ]);

            return false;
        }
    }
}
