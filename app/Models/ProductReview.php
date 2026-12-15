<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ProductReview extends Model
{
    public const STATUS_APPROVED = 'approved';
    public const STATUS_PENDING = 'pending';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'product_id',
        'user_id',
        'order_id',
        'rating',
        'title',
        'comment',
        'photos',
        'is_verified_purchase',
        'status',
        'report_count',
        'moderated_by',
        'moderated_at',
    ];

    protected $casts = [
        'rating' => 'integer',
        'photos' => 'array',
        'is_verified_purchase' => 'boolean',
        'report_count' => 'integer',
        'moderated_at' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function moderator()
    {
        return $this->belongsTo(User::class, 'moderated_by');
    }

    public function reports()
    {
        return $this->hasMany(ProductReviewReport::class, 'review_id');
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function getPhotoUrlsAttribute(): array
    {
        $paths = is_array($this->photos) ? $this->photos : [];
        return collect($paths)->map(function ($path) {
            $relative = str_starts_with($path, 'storage/') ? $path : 'storage/' . $path;
            return file_exists(public_path($relative)) ? asset($relative) : null;
        })->filter()->values()->all();
    }
}
