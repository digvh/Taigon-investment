<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()->isAdmin();
    }

    public function rules(): array
    {
        $productParam = $this->route('product');
        $productId = is_object($productParam) ? $productParam->id : $productParam;

        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'quantity' => 'required|integer|min:0',
            'category' => 'required|string|exists:categore,categories_name',
            'image' => 'nullable|image|max:2048',
            'gallery_images' => 'nullable|array|max:8',
            'gallery_images.*' => 'image|max:2048',
            'remove_image_ids' => 'nullable|array',
            'remove_image_ids.*' => 'integer|exists:product_images,id',
            'brand' => 'nullable|string|max:50',
            'model' => 'nullable|string|max:100',
            'sku' => ['nullable', 'string', 'max:64', Rule::unique('products', 'sku')->ignore($productId)],
            'barcode' => ['nullable', 'string', 'max:64', Rule::unique('products', 'barcode')->ignore($productId)],
            'warranty_months' => 'nullable|integer|min:0',
            'status' => 'required|in:active,inactive,out_of_stock',
            'is_featured' => 'nullable|boolean',
            'is_new_arrival' => 'nullable|boolean',
            'specs' => 'nullable|array',
            'specs.*.label' => 'nullable|string|max:120',
            'specs.*.value' => 'nullable|string|max:255',
            'custom_specs' => 'nullable|array',
            'custom_specs.*.label' => 'nullable|string|max:120',
            'custom_specs.*.value' => 'nullable|string|max:255',
            'variants' => 'nullable|array',
            'variants.*.id' => 'nullable|integer',
            'variants.*.name' => 'nullable|string|max:150',
            'variants.*.sku' => 'nullable|string|max:64',
            'variants.*.price' => 'nullable|numeric|min:0',
            'variants.*.stock_quantity' => 'nullable|integer|min:0',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'discount_price' => $this->discount_price !== '' ? $this->discount_price : null,
            'sku' => $this->sku !== '' ? trim((string) $this->sku) : null,
            'barcode' => $this->barcode !== '' ? trim((string) $this->barcode) : null,
            'is_featured' => $this->boolean('is_featured'),
            'is_new_arrival' => $this->boolean('is_new_arrival'),
        ]);
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Product name is required.',
            'price.required' => 'Price is required.',
            'price.min' => 'Price must be greater than or equal to 0.',
            'discount_price.lt' => 'Discount price must be lower than the regular price.',
            'quantity.required' => 'Quantity is required.',
            'category.required' => 'Category is required.',
            'category.exists' => 'Selected category does not exist.',
            'image.image' => 'File must be an image.',
            'image.max' => 'Image size must not exceed 2MB.',
            'status.in' => 'Invalid status selected.',
        ];
    }
}
