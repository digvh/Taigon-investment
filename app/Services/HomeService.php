<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use Illuminate\Support\Facades\Cache;

class HomeService
{
    public function getHomeData()
    {
        $categories = Cache::remember('home_categories', 86400, function () {
            return Category::where('status', 'active')
                ->orderBy('display_order')
                ->take(8)
                ->get();
        });

        $featuredProducts = Cache::remember('home_featured_products', 3600, function () {
            return Product::with('category')
                ->where('status', 'active')
                ->latest()
                ->take(8)
                ->get();
        });

        $stats = Cache::remember('home_stats', 21600, function () {
            return [
                'categories_count' => Category::where('status', 'active')->count(),
                'products_count' => Product::where('status', 'active')->count(),
                'customers_count' => User::where('role', 'customer')->count(),
                'orders_count' => Order::where('order_status', 'Completed')->count(),
            ];
        });

        return compact('categories', 'featuredProducts', 'stats');
    }
}