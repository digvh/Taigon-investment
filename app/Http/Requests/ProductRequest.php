<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
USE Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'category' => 'required|string|exists:categore,categories_name',
            'image' => 'nullable|image|max:2048',
            'brand' => 'nullable|string|max:50',
            'model' => 'nullable|string|max:100',
            'warranty_months' => 'nullable|integer|min:0',
            'status' => 'required|in:active,inactive,out_of_stock',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Product name is required.',
            'price.required' => 'Price is required.',
            'price.min' => 'Price must be greater than 0.',
            'quantity.required' => 'Quantity is required.',
            'category.required' => 'Category is required.',
            'category.exists' => 'Selected category does not exist.',
            'image.image' => 'File must be an image.',
            'image.max' => 'Image size must not exceed 2MB.',
            'status.in' => 'Invalid status selected.',
        ];
    }
}
