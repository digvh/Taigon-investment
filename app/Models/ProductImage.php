<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    protected $fillable = [
        'product_id',
        'image_path',
        'alt_text',
        'is_primary',
        'sort_order',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function getUrlAttribute(): string
    {
        $trimmed = ltrim((string) $this->image_path, '/');
        if (str_starts_with($trimmed, 'images/')) {
            return file_exists(public_path($trimmed))
                ? asset($trimmed)
                : asset('images/placeholder.svg');
        }

        $relativePath = str_starts_with($trimmed, 'storage/')
            ? $trimmed
            : 'storage/' . $trimmed;

        if (!file_exists(public_path($relativePath))) {
            return asset('images/placeholder.svg');
        }

        return asset($relativePath);
    }
}
