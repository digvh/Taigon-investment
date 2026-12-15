<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductSpecification;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ProductService
{
    public function getActiveProducts(array $filters = [], int $perPage = 12)
    {
        $version = CacheService::getProductCacheVersion();
        $cacheKey = 'products_v' . $version . '_' . md5(json_encode($filters) . $perPage . '_p' . request('page', 1));

        return Cache::remember($cacheKey, 3600, function () use ($filters, $perPage) {
            $query = Product::with(['category', 'images', 'specifications', 'activeVariants'])
                ->withCount('approvedReviews')
                ->withAvg('approvedReviews', 'rating')
                ->where('status', 'active');

            if (!empty($filters['category'])) {
                $query->where('category', $filters['category']);
            }
            if (!empty($filters['brand'])) {
                $query->where('brand', $filters['brand']);
            }
            if (!empty($filters['in_stock'])) {
                $query->where('quantity', '>', 0);
            }
            if (!empty($filters['collection'])) {
                match ($filters['collection']) {
                    'featured' => $query->featured(),
                    'new_arrivals' => $query->newArrivals(),
                    'best_sellers' => $query->where('sales_count', '>', 0),
                    'on_sale' => $query->onSale(),
                    default => null,
                };
            }
            if (isset($filters['min_price']) && $filters['min_price'] !== '' && $filters['min_price'] !== null) {
                $minPrice = (float) $filters['min_price'];
                $query->whereRaw('COALESCE(NULLIF(discount_price, 0), price) >= ?', [$minPrice]);
            }
            if (isset($filters['max_price']) && $filters['max_price'] !== '' && $filters['max_price'] !== null) {
                $maxPrice = (float) $filters['max_price'];
                $query->whereRaw('COALESCE(NULLIF(discount_price, 0), price) <= ?', [$maxPrice]);
            }
            if (!empty($filters['search']) && is_scalar($filters['search'])) {
                $query->search(trim((string) $filters['search']));
            }
            if (!empty($filters['spec']) && is_array($filters['spec'])) {
                foreach ($filters['spec'] as $specKey => $specVal) {
                    if (is_scalar($specVal) && (string) $specVal !== '') {
                        $query->whereHas('specifications', function ($sq) use ($specKey, $specVal) {
                            $sq->where('spec_key', (string) $specKey)
                                ->where('spec_value', (string) $specVal);
                        });
                    }
                }
            }

            $sort = $filters['sort'] ?? (!empty($filters['collection']) && $filters['collection'] === 'best_sellers' ? 'best_selling' : 'newest');
            switch ($sort) {
                case 'price_asc':
                    $query->orderByRaw('COALESCE(NULLIF(discount_price, 0), price) ASC');
                    break;
                case 'price_desc':
                    $query->orderByRaw('COALESCE(NULLIF(discount_price, 0), price) DESC');
                    break;
                case 'name_asc':
                    $query->orderBy('name', 'asc');
                    break;
                case 'best_selling':
                    $query->orderByDesc('sales_count')->orderByDesc('id');
                    break;
                default:
                    $query->orderBy('id', 'desc');
            }

            return $query->paginate($perPage);
        });
    }

    public function getFilterOptions(?string $category = null): array
    {
        $version = CacheService::getProductCacheVersion();
        $cacheKey = 'filter_opts_v' . $version . '_' . md5((string) $category);

        return Cache::remember($cacheKey, 3600, function () use ($category) {
            $productQuery = Product::where('status', 'active');
            if ($category) {
                $productQuery->where('category', $category);
            }

            $brands = (clone $productQuery)
                ->whereNotNull('brand')
                ->where('brand', '!=', '')
                ->distinct()
                ->orderBy('brand')
                ->pluck('brand');

            $productIds = (clone $productQuery)->pluck('id');
            $specs = ProductSpecification::whereIn('product_id', $productIds)
                ->orderBy('sort_order')
                ->get(['spec_key', 'spec_label', 'spec_value']);

            $specOptions = [];
            foreach ($specs as $spec) {
                if (!isset($specOptions[$spec->spec_key])) {
                    $specOptions[$spec->spec_key] = [
                        'label' => $spec->spec_label,
                        'values' => [],
                    ];
                }
                if (!in_array($spec->spec_value, $specOptions[$spec->spec_key]['values'], true)) {
                    $specOptions[$spec->spec_key]['values'][] = $spec->spec_value;
                }
            }

            return [
                'brands' => $brands,
                'specOptions' => $specOptions,
            ];
        });
    }

    public function getRelatedProducts(Product $product, int $limit = 4)
    {
        $version = CacheService::getProductCacheVersion();
        $cacheKey = 'related_products_v' . $version . '_' . $product->id;

        return Cache::remember($cacheKey, 3600, function () use ($product, $limit) {
            $categoryName = $product->getAttributes()['category']
                ?? ($product->category instanceof Category ? $product->category->categories_name : $product->category);

            return Product::with('images')
                ->withCount('approvedReviews')
                ->withAvg('approvedReviews', 'rating')
                ->where('category', $categoryName)
                ->where('id', '!=', $product->id)
                ->where('status', 'active')
                ->limit($limit)
                ->get();
        });
    }

    public function getRecentlyViewedProducts(array $excludeIds = [], int $limit = 4)
    {
        $ids = collect(session('recently_viewed_products', []))
            ->reject(fn ($id) => in_array((int) $id, $excludeIds, true))
            ->take($limit)
            ->values();

        if ($ids->isEmpty()) {
            return collect();
        }

        $products = Product::with('images')
            ->whereIn('id', $ids)
            ->where('status', 'active')
            ->get()
            ->keyBy('id');

        return $ids->map(fn ($id) => $products->get((int) $id))->filter()->values();
    }

    public function clearProductCache(): void
    {
        CacheService::clearProductCaches();
        Log::info('Product cache cleared');
    }
}
