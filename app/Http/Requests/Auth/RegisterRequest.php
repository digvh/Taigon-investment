<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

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
            'email' => 'nullable|email|max:255|unique:users,email',
            'username' => 'required|string|max:255|unique:users|alpha_dash',
            'phone' => 'nullable|string|max:20|regex:/^[0-9]{9}$/',
            'address' => 'nullable|string|max:500',
            'password' => 'required|string|min:8|confirmed',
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
            'username.unique' => 'This username is already taken.',
            'username.alpha_dash' => 'Username may only contain letters, numbers, dashes and underscores.',
            'phone.regex' => 'Phone number must be 9 digits.',
            'address.required' => 'Address is required.',
            'password.min' => 'Password must be at least 8 characters.',
            'terms.accepted' => 'You must accept the terms and conditions.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'username' => strtolower(trim((string) $this->username)),
            'phone' => $this->phone !== null ? preg_replace('/[^0-9]/', '', (string) $this->phone) : null,
        ]);
    }
}
