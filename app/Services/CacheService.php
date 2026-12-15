<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class CacheService
{
    public static function getProductCacheVersion(): int
    {
        return (int) Cache::rememberForever('products_cache_version', fn () => 1);
    }

    public static function clearProductCaches(): void
    {
        if (!Cache::has('products_cache_version')) {
            Cache::forever('products_cache_version', 2);
        } else {
            Cache::increment('products_cache_version');
        }

        Cache::forget('active_categories');
        Cache::forget('footer_top_categories');
        Cache::forget('products_active_count');
        Cache::forget('admin_dashboard_stats');
        Cache::forget('active_automatic_promotions');
        self::clearHomeCaches();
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
        Cache::forget('home_showcase_products');
        Cache::forget('home_new_arrivals');
        Cache::forget('home_best_sellers');
        Cache::forget('home_stats');
    }
}