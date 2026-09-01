<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Order $order): bool
    {
        // Admin can view all orders
        if ($user->isAdmin()) {
            return true;
        }
        // Courier can view assigned orders
        if ($user->isCourier() && $order->courier_id === $user->id) {
            return true;
        }
        // Customer can only view their own orders
        return $order->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isCustomer();
    }

    public function update(User $user, Order $order): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isCourier() && $order->courier_id === $user->id) {
            return true;
        }
        return false;
    }

    public function delete(User $user, Order $order): bool
    {
        return $user->isAdmin();
    }

    public function assignCourier(User $user, Order $order): bool
    {
        return $user->isAdmin();
    }
}
