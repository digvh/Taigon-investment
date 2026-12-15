<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class OrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'email' => 'required|email|max:100',
            'phone' => 'required|string|max:20',
            'city' => 'required|string|max:50',
            'state' => 'required|string|max:50',
            'address' => 'required|string|max:500',
            'delivery_zone_id' => 'nullable|integer|exists:delivery_zones,id',
            'notification_method' => 'in:email,sms,whatsapp,both',
            'coupon_code' => 'nullable|string|max:64',
            'payment_method' => 'nullable|in:mobile_money,bank_transfer,card,cash_on_delivery',
            'payment_channel' => 'nullable|in:mpesa,tigopesa,airtel_money,halopesa,visa_mastercard,crdb_nmb',
            'payer_phone' => 'nullable|string|max:30',
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required' => 'First name is required.',
            'last_name.required' => 'Last name is required.',
            'email.required' => 'Email address is required.',
            'phone.required' => 'Phone number is required.',
            'city.required' => 'City is required.',
            'state.required' => 'Region is required.',
            'address.required' => 'Delivery address is required.',
        ];
    }
}
