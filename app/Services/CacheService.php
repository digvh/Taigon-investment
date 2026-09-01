<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class CacheService
{
    public static function clearProductCaches(): void
    {
        Cache::flush(); // Simple approach
        // Or use tags: Cache::tags(['products'])->flush();
    }

    public static function clearUserCaches(int $userId): void
    {
        Cache::forget('cart_' . $userId);
        Cache::forget('user_orders_' . $userId);
    }

    public static function clearHomeCaches(): void
    {
        Cache::forget('home_categories');
        Cache::forget('home_featured_products');
        Cache::forget('home_stats');
    }
}