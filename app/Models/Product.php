<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'quantity',
        'category',
        'image',
        'brand',
        'model',
        'warranty_months',
        'status',
    ];

    protected $casts = [
        'price'             => 'decimal:2',
        'quantity'          => 'integer',
        'warranty_months'   => 'integer',
    ];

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
                ->orWhereLike('description', "%{$searchTerm}%");
        });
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

    /**
     * Get the image URL (handles both local and S3).
     */
    public function getImageUrlAttribute(): string
    {
        if (!$this->image) {
            return asset('images/placeholder.svg');
        }

        $relativePath = str_starts_with($this->image, 'storage/')
            ? $this->image
            : 'storage/' . $this->image;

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
