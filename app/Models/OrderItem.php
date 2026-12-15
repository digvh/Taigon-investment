<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'variant_id',
        'variant_name',
        'quantity',
        'price',
    ];

    protected $casts = [
        'variant_id' => 'integer',
        'quantity' => 'integer',
        'price' => 'decimal:2',
    ];

    // Relationships
    public function order()
    {
        return $this->belongsTo(Order::class);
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
    public function getSubtotalAttribute()
    {
        return $this->quantity * $this->price;
    }

    public function getFormattedSubtotalAttribute()
    {
        return 'TShs ' . number_format($this->subtotal, 0);
    }

    public function getFormattedPriceAttribute()
    {
        return 'TShs ' . number_format($this->price, 0);
    }

    public function getProductNameAttribute()
    {
        return $this->product ? $this->product->name : 'Product #' . $this->product_id;
    }
}