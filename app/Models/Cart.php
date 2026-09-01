<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $table = 'cart';

    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
        'added_at',
        'updated_at',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'added_at' => 'datetime',
        'updated_at' => 'datetime',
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

    // Accessors
    public function getSubtotalAttribute()
    {
        return $this->quantity * $this->product->price;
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
        $items = self::with('product')->where('user_id', $userId)->get();
        return $items->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });
    }
}