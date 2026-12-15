<?php

namespace App\Http\Requests\Auth;
use App\Rules\ReCaptcha;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Everyone can attempt login
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $requireCaptcha = app()->environment('production') && filled(config('services.recaptcha.secret_key'));

        return [
            'username' => 'required|string|max:255',
            'password' => 'required|string|min:8',
            'remember' => 'boolean',
            'g-recaptcha-response' => [$requireCaptcha ? 'required' : 'sometimes', new ReCaptcha],
        ];
    }

    /**
     * Get custom error messages.
     */
    public function messages(): array
    {
        return [
            'username.required' => 'Please enter your username.',
            'password.required' => 'Please enter your password.',
            'password.min' => 'Password must be at least 8 characters.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'username' => strtolower(trim((string) $this->username)),
        ]);
    }
}
