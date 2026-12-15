<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    public const TYPE_PERCENTAGE = 'percentage';
    public const TYPE_FIXED = 'fixed';

    public const SCOPE_ALL = 'all';
    public const SCOPE_CATEGORY = 'category';
    public const SCOPE_PRODUCT = 'product';

    protected $fillable = [
        'name',
        'code',
        'description',
        'discount_type',
        'discount_value',
        'scope',
        'target_category',
        'min_order_amount',
        'usage_limit',
        'per_customer_limit',
        'used_count',
        'starts_at',
        'ends_at',
        'is_active',
    ];

    protected $casts = [
        'discount_value' => 'decimal:2',
        'min_order_amount' => 'decimal:2',
        'usage_limit' => 'integer',
        'per_customer_limit' => 'integer',
        'used_count' => 'integer',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'promotion_product');
    }

    public function usages()
    {
        return $this->hasMany(PromotionUsage::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function scopeCurrentlyActive(Builder $query): Builder
    {
        $now = now();
        return $query->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now))
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now));
    }

    public function scopeAutomatic(Builder $query): Builder
    {
        return $query->whereNull('code');
    }

    public function isWithinDateWindow(): bool
    {
        $now = now();
        if (!$this->is_active) {
            return false;
        }
        if ($this->starts_at && $this->starts_at->gt($now)) {
            return false;
        }
        if ($this->ends_at && $this->ends_at->lt($now)) {
            return false;
        }
        return true;
    }

    public function appliesToProduct(Product $product): bool
    {
        if ($this->scope === self::SCOPE_ALL) {
            return true;
        }
        if ($this->scope === self::SCOPE_CATEGORY) {
            return $this->target_category === $product->getRawOriginal('category');
        }
        if ($this->scope === self::SCOPE_PRODUCT) {
            if ($this->relationLoaded('products')) {
                return $this->products->contains('id', $product->id);
            }
            return $this->products()->where('products.id', $product->id)->exists();
        }
        return false;
    }

    public function computeDiscountForAmount(float $amount): float
    {
        if ($amount <= 0) {
            return 0.0;
        }
        if ($this->discount_type === self::TYPE_PERCENTAGE) {
            $discount = $amount * ((float) $this->discount_value / 100);
        } else {
            $discount = (float) $this->discount_value;
        }
        return round(min($amount, max(0.0, $discount)), 2);
    }

    public function getBadgeTextAttribute(): string
    {
        if ($this->discount_type === self::TYPE_PERCENTAGE) {
            return '-' . rtrim(rtrim((string) $this->discount_value, '0'), '.') . '%';
        }
        return '-TShs ' . number_format((float) $this->discount_value, 0);
    }
}
