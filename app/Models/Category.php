<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected $table = 'categore';

    protected $fillable = [
        'categories_name',
        'image',
        'description',
        'display_order',
        'status',
    ];

    protected $casts = [
        'display_order' => 'integer',
    ];

    // Relationships
    public function products()
    {
        return $this->hasMany(Product::class, 'category', 'categories_name');
    }

    // Scopes – all with proper Builder type hints
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('status', 'inactive');
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('display_order', 'asc');
    }

    // Accessors
    public function getProductCountAttribute(): int
    {
        return $this->products()->where('status', 'active')->count();
    }

    public function getSeoSlugAttribute(): string
    {
        $slug = Str::slug((string) ($this->categories_name ?? ''));

        return $slug !== '' ? $slug : (string) ($this->getKey() ?? 'all');
    }

    public function getStatusBadgeAttribute(): string
    {
        return $this->status === 'active'
            ? '<span class="badge bg-success">Active</span>'
            : '<span class="badge bg-danger">Inactive</span>';
    }

    // Mutator – with proper type hint
    public function setCategoriesNameAttribute(string $value): void
    {
        $this->attributes['categories_name'] = ucwords(strtolower(trim($value)));
    }
}
