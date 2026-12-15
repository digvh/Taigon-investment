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
        $relativePath = str_starts_with($this->image_path, 'storage/')
            ? $this->image_path
            : 'storage/' . $this->image_path;

        if (!file_exists(public_path($relativePath))) {
            return asset('images/placeholder.svg');
        }

        return asset($relativePath);
    }
}
