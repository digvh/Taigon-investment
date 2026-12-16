<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => 'nullable|string|max:255',
            'email' => 'nullable|email:rfc|max:255|unique:users,email',
            'username' => 'required|string|min:3|max:50|unique:users|alpha_dash',
            'phone' => 'nullable|string|regex:/^[0-9]{9,13}$/',
            'address' => 'nullable|string|max:500',
            'password' => ['required', 'string', 'max:128', Password::min(8)->letters()->numbers(), 'confirmed'],
            'role' => 'nullable|in:customer,courier',
            'vehicle_type' => 'nullable|string|max:100',
            'license_plate' => 'nullable|string|max:50',
            'terms' => 'accepted',
        ];
    }

    public function messages(): array
    {
        return [
            'username.required' => 'Username is required.',
            'username.min' => 'Username must be at least 3 characters.',
            'username.unique' => 'This username is already taken.',
            'username.alpha_dash' => 'Username may only contain letters, numbers, dashes and underscores.',
            'phone.regex' => 'Enter a valid Tanzanian phone number (e.g. 0740610143 or 740610143).',
            'address.required' => 'Address is required.',
            'password.min' => 'Password must be at least 8 characters with letters and numbers.',
            'terms.accepted' => 'You must accept the terms and conditions.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $cleanPhone = null;
        if ($this->phone !== null && trim((string) $this->phone) !== '') {
            $digits = preg_replace('/[^0-9]/', '', (string) $this->phone);
            if (strlen($digits) === 10 && str_starts_with($digits, '0')) {
                $digits = substr($digits, 1);
            } elseif (strlen($digits) === 12 && str_starts_with($digits, '255')) {
                $digits = substr($digits, 3);
            }
            $cleanPhone = $digits;
        }

        $this->merge([
            'username' => strtolower(trim((string) $this->username)),
            'phone' => $cleanPhone,
        ]);
    }
}
