<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'discount_price',
        'quantity',
        'category',
        'image',
        'brand',
        'model',
        'sku',
        'barcode',
        'slug',
        'warranty_months',
        'status',
        'is_featured',
        'is_new_arrival',
        'view_count',
        'sales_count',
    ];

    protected $casts = [
        'price'             => 'decimal:2',
        'discount_price'    => 'decimal:2',
        'quantity'          => 'integer',
        'warranty_months'   => 'integer',
        'is_featured'       => 'boolean',
        'is_new_arrival'    => 'boolean',
        'view_count'        => 'integer',
        'sales_count'       => 'integer',
    ];

    public function getRouteKey()
    {
        return $this->slug ?: $this->getKey();
    }

    public function resolveRouteBinding($value, $field = null)
    {
        if ($field) {
            return $this->where($field, $value)->firstOrFail();
        }

        if (is_numeric($value)) {
            return $this->where('id', (int) $value)->firstOrFail();
        }

        return $this->where('slug', $value)->firstOrFail();
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $product) {
            if (empty($product->slug) && !empty($product->name)) {
                $base = Str::slug($product->name) ?: 'product';
                $candidate = $base;
                $i = 1;
                while (static::where('slug', $candidate)->exists()) {
                    $candidate = "{$base}-{$i}";
                    $i++;
                }
                $product->slug = $candidate;
            }
        });
    }

    // ============================================================
    // Relationships
    // ============================================================

    public function category()
    {
        return $this->belongsTo(Category::class, 'category', 'categories_name');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function cartItems()
    {
        return $this->hasMany(Cart::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function specifications()
    {
        return $this->hasMany(ProductSpecification::class)->orderBy('sort_order')->orderBy('id');
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class)->orderBy('id');
    }

    public function activeVariants()
    {
        return $this->hasMany(ProductVariant::class)->where('is_active', true)->orderBy('id');
    }

    public function reviews()
    {
        return $this->hasMany(ProductReview::class)->latest();
    }

    public function approvedReviews()
    {
        return $this->hasMany(ProductReview::class)
            ->where('status', ProductReview::STATUS_APPROVED)
            ->latest();
    }

    public function promotions()
    {
        return $this->belongsToMany(Promotion::class, 'promotion_product');
    }

    // ============================================================
    // Scopes
    // ============================================================

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('status', 'inactive');
    }

    public function scopeOutOfStock(Builder $query): Builder
    {
        return $query->where('status', 'out_of_stock')->orWhere('quantity', 0);
    }

    public function scopeInStock(Builder $query): Builder
    {
        return $query->where('quantity', '>', 0)->where('status', 'active');
    }

    public function scopeLowStock(Builder $query, int $threshold = 5): Builder
    {
        return $query->where('quantity', '<=', $threshold)
            ->where('quantity', '>', 0)
            ->where('status', 'active');
    }

    public function scopeByCategory(Builder $query, string $category): Builder
    {
        return $query->where('category', $category);
    }

    public function scopePriceRange(Builder $query, float $min, float $max): Builder
    {
        return $query->whereBetween('price', [$min, $max]);
    }

    public function scopeSearch(Builder $query, string $searchTerm): Builder
    {
        return $query->where(function (Builder $q) use ($searchTerm) {
            $q->whereLike('name', "%{$searchTerm}%")
                ->orWhereLike('description', "%{$searchTerm}%")
                ->orWhereLike('brand', "%{$searchTerm}%")
                ->orWhereLike('model', "%{$searchTerm}%")
                ->orWhereLike('sku', "%{$searchTerm}%")
                ->orWhereLike('barcode', "%{$searchTerm}%")
                ->orWhereHas('specifications', function (Builder $sq) use ($searchTerm) {
                    $sq->whereLike('spec_value', "%{$searchTerm}%");
                });
        });
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeNewArrivals(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->where('is_new_arrival', true)
                ->orWhere('created_at', '>=', now()->subDays(30));
        });
    }

    public function scopeOnSale(Builder $query): Builder
    {
        return $query->whereNotNull('discount_price')
            ->where('discount_price', '>', 0)
            ->whereColumn('discount_price', '<', 'price');
    }

    public function scopeBestSellers(Builder $query): Builder
    {
        return $query->orderByDesc('sales_count')->orderByDesc('id');
    }

    // ============================================================
    // Accessors
    // ============================================================

    public function getFormattedPriceAttribute(): string
    {
        return 'TShs ' . number_format($this->price, 0);
    }

    public function getStockStatusAttribute(): string
    {
        if ($this->quantity == 0) {
            return 'out_of_stock';
        }
        if ($this->quantity <= 5) {
            return 'low_stock';
        }
        return 'in_stock';
    }

    public function getStockBadgeAttribute(): string
    {
        $badges = [
            'in_stock'     => '<span class="badge bg-success">In Stock</span>',
            'low_stock'    => '<span class="badge bg-warning">Low Stock</span>',
            'out_of_stock' => '<span class="badge bg-danger">Out of Stock</span>',
        ];
        return $badges[$this->stock_status] ?? '';
    }

    public function getCategoryNameAttribute(): string
    {
        $relation = $this->relationLoaded('category') ? $this->getRelation('category') : null;
        if ($relation instanceof Category) {
            return $relation->categories_name;
        }
        return (string) ($this->attributes['category'] ?? '');
    }

    public function getIsInStockAttribute(): bool
    {
        return $this->quantity > 0 && $this->status === 'active';
    }

    public function getHasDiscountAttribute(): bool
    {
        return $this->discount_price !== null
            && (float) $this->discount_price > 0
            && (float) $this->discount_price < (float) $this->price;
    }

    public function getEffectivePriceAttribute(): float
    {
        return $this->has_discount ? (float) $this->discount_price : (float) $this->price;
    }

    public function getActivePromotionAttribute(): ?array
    {
        return app(\App\Services\PromotionService::class)->bestAutomaticPromotionForProduct($this);
    }

    public function getPromotionalPriceAttribute(): float
    {
        $promo = $this->active_promotion;
        return $promo ? (float) $promo['final_price'] : $this->effective_price;
    }

    public function getHasAnyPromotionAttribute(): bool
    {
        return $this->has_discount || $this->active_promotion !== null;
    }

    public function getDiscountPercentageAttribute(): int
    {
        if (!$this->has_discount || (float) $this->price <= 0) {
            return 0;
        }
        return (int) round((((float) $this->price - (float) $this->discount_price) / (float) $this->price) * 100);
    }

    public function getGalleryUrlsAttribute(): array
    {
        $urls = [];
        if ($this->image) {
            $urls[] = $this->image_url;
        }
        if ($this->relationLoaded('images') || $this->images()->exists()) {
            foreach ($this->images as $img) {
                $url = $img->url;
                if (!in_array($url, $urls, true)) {
                    $urls[] = $url;
                }
            }
        }
        if (empty($urls)) {
            $urls[] = asset('images/placeholder.svg');
        }
        return $urls;
    }

    public function getRatingSummaryAttribute(): array
    {
        $approved = $this->relationLoaded('approvedReviews')
            ? $this->getRelation('approvedReviews')
            : $this->approvedReviews()->get(['rating']);

        $total = $approved->count();
        $average = $total > 0 ? round((float) $approved->avg('rating'), 1) : 0.0;
        $distribution = [];

        for ($star = 5; $star >= 1; $star--) {
            $count = $approved->where('rating', $star)->count();
            $distribution[$star] = [
                'count' => $count,
                'percent' => $total > 0 ? (int) round(($count / $total) * 100) : 0,
            ];
        }

        return [
            'average' => $average,
            'count' => $total,
            'distribution' => $distribution,
        ];
    }

    /**
     * Get the image URL (handles both local and S3).
     */
    public function getImageUrlAttribute(): string
    {
        if (!$this->image) {
            return asset('images/placeholder.svg');
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        $trimmed = ltrim($this->image, '/');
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

    // ============================================================
    // Mutators
    // ============================================================

    public function setNameAttribute(string $value): void
    {
        $this->attributes['name'] = trim($value);
    }

    public function setPriceAttribute(float $value): void
    {
        $this->attributes['price'] = $value;
    }

    public function setDescriptionAttribute(?string $value): void
    {
        $this->attributes['description'] = $value ? trim($value) : null;
    }

    // ============================================================
    // Helper Methods
    // ============================================================

    public function isInStock(): bool
    {
        return $this->quantity > 0 && $this->status === 'active';
    }

    public function canOrder(int $quantity): bool
    {
        return $this->isInStock() && $this->quantity >= $quantity;
    }

    public function decrementStock(int $quantity): bool
    {
        if ($this->canOrder($quantity)) {
            $this->decrement('quantity', $quantity);
            return true;
        }
        return false;
    }

    public function incrementStock(int $quantity): bool
    {
        $this->increment('quantity', $quantity);
        return true;
    }

    public function getPriceFormatted(): string
    {
        return 'TShs ' . number_format($this->price, 2);
    }

    public function isLaptop(): bool
    {
        return str_contains($this->category, 'Laptop');
    }

    public function isPrinter(): bool
    {
        return str_contains($this->category, 'Printer');
    }

    public function getLowStockThreshold(): int
    {
        return 5;
    }

    public function getFullTitleAttribute(): string
    {
        $parts = array_filter([$this->brand, $this->model, $this->name]);
        return implode(' - ', $parts);
    }
}
