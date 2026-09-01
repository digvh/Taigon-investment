<?php

namespace App\Traits;

/**
 * Trait HasRoles
 *
 * @property string $role   The user's role (admin, courier, customer)
 * @property string $email  The user's email address
 *
 * @mixin \Illuminate\Foundation\Auth\User  // Optional: helps IDE for User methods
 */
trait HasRoles
{
    /**
     * Check if the user has a specific role.
     */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    /**
     * Check if the user has any of the given roles.
     */
    public function hasAnyRole(array $roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    /**
     * Check if the user is a super administrator.
     */
    public function isSuperAdmin(): bool
    {
        return $this->hasRole('admin') && $this->email === 'admin@taigoninvestment.co.tz';
    }
}