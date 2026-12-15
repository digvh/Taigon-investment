<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Traits\HasRoles;
use App\Traits\Sanitizable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, Sanitizable;

    protected $fillable = [
        'full_name',
        'email',
        'username',
        'phone',
        'address',
        'password',
        'role',
        'is_active',
        'notify_email',
        'notify_sms',
        'notify_whatsapp',
        'google_id',
        'reset_token',
        'reset_expiry',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'reset_token',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'notify_email' => 'boolean',
        'notify_sms' => 'boolean',
        'notify_whatsapp' => 'boolean',
        'reset_expiry' => 'datetime',
    ];

    // ✅ Remove full_name and email from sanitize
    protected $sanitize = [
        'username' => 'trim|lowercase',
        'phone' => 'trim',
        'address' => 'trim|strip_tags',
    ];

    // Relationships
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function cart()
    {
        return $this->hasMany(Cart::class);
    }

    public function courierDeliveries()
    {
        return $this->hasMany(Order::class, 'courier_id');
    }

    public function courierProfile()
    {
        return $this->hasOne(Courier::class);
    }

    public function serviceRequests()
    {
        return $this->hasMany(ServiceRequest::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function addresses()
    {
        return $this->hasMany(UserAddress::class);
    }

    public function reviews()
    {
        return $this->hasMany(ProductReview::class);
    }

    public function quotations()
    {
        return $this->hasMany(Quotation::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function orderReturns()
    {
        return $this->hasMany(OrderReturn::class);
    }

    public function firstUnreviewedVerifiedOrderId(int $productId): ?int
    {
        $verifiedOrderIds = Order::where('user_id', $this->id)
            ->whereIn('order_status', [Order::STATUS_DELIVERED, Order::STATUS_COMPLETED])
            ->whereHas('items', fn ($q) => $q->where('product_id', $productId))
            ->orderByDesc('id')
            ->pluck('id');

        if ($verifiedOrderIds->isEmpty()) {
            return null;
        }

        $alreadyReviewedOrderIds = ProductReview::where('user_id', $this->id)
            ->where('product_id', $productId)
            ->pluck('order_id');

        $eligible = $verifiedOrderIds->diff($alreadyReviewedOrderIds)->first();
        return $eligible ? (int) $eligible : null;
    }

    // Scopes
    public function scopeAdmins(Builder $query): Builder
    {
        return $query->where('role', 'admin');
    }

    public function scopeCustomers(Builder $query): Builder
    {
        return $query->where('role', 'customer');
    }

    public function scopeCouriers(Builder $query): Builder
    {
        return $query->where('role', 'courier');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    // Role helpers
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isCourier(): bool
    {
        return $this->role === 'courier';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    // No getFullNameAttribute – we don't use it.
}
