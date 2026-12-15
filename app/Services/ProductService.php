<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ProductService
{
    public function getActiveProducts(array $filters = [], int $perPage = 12)
    {
        $version = CacheService::getProductCacheVersion();
        $cacheKey = 'products_v' . $version . '_' . md5(json_encode($filters) . $perPage . '_p' . request('page', 1));
        return Cache::remember($cacheKey, 3600, function () use ($filters, $perPage) {
            $query = Product::with('category')->where('status', 'active');

            if (!empty($filters['category'])) {
                $query->where('category', $filters['category']);
            }
            if (isset($filters['min_price'])) {
                $query->where('price', '>=', $filters['min_price']);
            }
            if (isset($filters['max_price'])) {
                $query->where('price', '<=', $filters['max_price']);
            }

            $sort = $filters['sort'] ?? 'newest';
            switch ($sort) {
                case 'price_asc': $query->orderBy('price', 'asc'); break;
                case 'price_desc': $query->orderBy('price', 'desc'); break;
                case 'name_asc': $query->orderBy('name', 'asc'); break;
                default: $query->orderBy('id', 'desc');
            }

            return $query->paginate($perPage);
        });
    }

    public function getRelatedProducts(Product $product, int $limit = 4)
    {
        $cacheKey = 'related_products_' . $product->id;
        return Cache::remember($cacheKey, 3600, function () use ($product, $limit) {
            $categoryName = $product->getAttributes()['category']
                ?? ($product->category instanceof Category ? $product->category->categories_name : $product->category);

            return Product::where('category', $categoryName)
                ->where('id', '!=', $product->id)
                ->where('status', 'active')
                ->limit($limit)
                ->get();
        });
    }

    public function clearProductCache(): void
    {
        CacheService::clearProductCaches();
        Log::info('Product cache cleared');
    }
}