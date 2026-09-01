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
         return [
           'username' => 'required|string|exists:users,username',
            'password' => 'required|string|min:8',
            'remember' => 'boolean',
              'g-recaptcha-response' => ['sometimes', new ReCaptcha],
        ];
    }

    /**
     * Get custom error messages.
     */
    public function messages(): array
    {
        return [
            'username.required' => 'Please enter your username.',
            'username.exists' => 'This username is not registered.',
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
            'username' => strtolower(trim($this->username)),
        ]);
    }
}
