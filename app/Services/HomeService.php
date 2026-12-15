<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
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
            $featured = Product::with(['category', 'images'])
                ->withCount('approvedReviews')
                ->withAvg('approvedReviews', 'rating')
                ->where('status', 'active')
                ->featured()
                ->latest()
                ->take(8)
                ->get();

            if ($featured->isEmpty()) {
                return Product::with(['category', 'images'])
                    ->withCount('approvedReviews')
                    ->withAvg('approvedReviews', 'rating')
                    ->where('status', 'active')
                    ->latest()
                    ->take(8)
                    ->get();
            }

            return $featured;
        });

        $newArrivals = Cache::remember('home_new_arrivals', 3600, function () {
            return Product::with(['category', 'images'])
                ->withCount('approvedReviews')
                ->withAvg('approvedReviews', 'rating')
                ->where('status', 'active')
                ->newArrivals()
                ->latest()
                ->take(4)
                ->get();
        });

        $bestSellers = Cache::remember('home_best_sellers', 3600, function () {
            return Product::with(['category', 'images'])
                ->withCount('approvedReviews')
                ->withAvg('approvedReviews', 'rating')
                ->where('status', 'active')
                ->where('sales_count', '>', 0)
                ->bestSellers()
                ->take(4)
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

        $showcaseProducts = Cache::remember('home_showcase_products', 3600, function () {
            return Product::with(['category', 'images'])
                ->where('status', 'active')
                ->where('quantity', '>', 0)
                ->orderByDesc('is_featured')
                ->orderByDesc('is_new_arrival')
                ->orderByDesc('id')
                ->take(10)
                ->get();
        });

        $recentlyViewed = app(ProductService::class)->getRecentlyViewedProducts([], 4);

        return compact('categories', 'featuredProducts', 'newArrivals', 'bestSellers', 'showcaseProducts', 'recentlyViewed', 'stats');
    }
}
