<?php

namespace App\Rules;

use App\Services\ReCaptchaService;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ReCaptcha implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $service = app(ReCaptchaService::class);

        if (!$service->verify($value)) {
            $fail('Please confirm you are not a robot.');
        }
    }
}