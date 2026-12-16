<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class ProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        $userId = Auth::id();

        return [
            'full_name' => 'required|string|max:255',
            'email' => 'required|email:rfc|max:255|unique:users,email,' . $userId,
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'current_password' => 'nullable|required_with:password|current_password',
            'password' => ['nullable', 'string', 'max:128', Password::min(8)->letters()->numbers(), 'confirmed'],
            'password_confirmation' => 'nullable|string|min:8|max:128',
            'notify_email' => 'nullable|boolean',
            'notify_sms' => 'nullable|boolean',
            'notify_whatsapp' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'Full name is required.',
            'phone.required' => 'Phone number is required.',
            'address.required' => 'Address is required.',
            'current_password.current_password' => 'Current password is incorrect.',
            'password.min' => 'New password must be at least 8 characters.',
            'password.confirmed' => 'Passwords do not match.',
        ];
    }
}
