<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ReCaptchaService
{
    private string $secretKey;
    private string $verifyUrl = 'https://www.google.com/recaptcha/api/siteverify';

    public function __construct()
    {
        $this->secretKey = config('services.recaptcha.secret_key');
    }

    public function verify(string $token): bool
    {
        if (empty($token) || app()->environment('local')) {
            // Skip verification in local environment
            return true;
        }

        $response = Http::asForm()->post($this->verifyUrl, [
            'secret' => $this->secretKey,
            'response' => $token,
        ]);

        $data = $response->json();

        return $data['success'] ?? false;
    }
}