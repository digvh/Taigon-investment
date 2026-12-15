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
