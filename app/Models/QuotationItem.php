<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuotationItem extends Model
{
    protected $fillable = [
        'quotation_id',
        'product_id',
        'variant_id',
        'item_name',
        'quantity',
        'requested_unit_price',
        'quoted_unit_price',
        'line_total',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'requested_unit_price' => 'decimal:2',
        'quoted_unit_price' => 'decimal:2',
        'line_total' => 'decimal:2',
    ];

    public function quotation()
    {
        return $this->belongsTo(Quotation::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }
}
