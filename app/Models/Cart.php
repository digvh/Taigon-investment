<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $table = 'carts';

    protected $fillable = [
        'user_id',
        'product_id',
        'variant_id',
        'quantity',
    ];

    protected $casts = [
        'variant_id' => 'integer',
        'quantity' => 'integer',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }

    // Accessors
    public function getUnitPriceAttribute(): float
    {
        if ($this->variant) {
            return (float) $this->variant->price;
        }
        return $this->product ? $this->product->promotional_price : 0.0;
    }

    public function getSubtotalAttribute()
    {
        return $this->quantity * $this->unit_price;
    }

    public function getFormattedSubtotalAttribute()
    {
        return 'TShs ' . number_format($this->subtotal, 0);
    }

    // Scopes
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Helper Methods
    public static function getTotalItems($userId)
    {
        return self::where('user_id', $userId)->sum('quantity');
    }

    public static function getTotalPrice($userId)
    {
        $items = self::with(['product', 'variant'])->where('user_id', $userId)->get();
        return $items->sum(function ($item) {
            return $item->quantity * $item->unit_price;
        });
    }
}