<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    protected ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    /**
     * Display a listing of products with caching.
     */
    public function index(Request $request)
    {
        $filters = $request->only([
            'category',
            'brand',
            'in_stock',
            'collection',
            'min_price',
            'max_price',
            'sort',
            'search',
            'spec',
        ]);
        $perPage = min(48, max(6, (int) $request->get('per_page', 12)));

        $products = $this->productService->getActiveProducts($filters, $perPage);
        $categories = Cache::remember('active_categories', 86400, function () {
            return \App\Models\Category::where('status', 'active')
                ->withCount(['products' => fn ($q) => $q->where('status', 'active')])
                ->orderBy('display_order')
                ->get();
        });
        $activeProductCount = Cache::remember('products_active_count', 3600, function () {
            return Product::where('status', 'active')->count();
        });
        $filterOptions = $this->productService->getFilterOptions($filters['category'] ?? null);
        $brands = $filterOptions['brands'];
        $specOptions = $filterOptions['specOptions'];

        if ($request->ajax()) {
            return response()->json([
                'html' => view('partials.product-list', compact('products'))->render(),
                'pagination' => $products->links()->toHtml(),
                'total' => $products->total(),
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
            ]);
        }

        return view('products.index', compact('products', 'categories', 'activeProductCount', 'brands', 'specOptions'));
    }

    /**
     * SEO-friendly category landing page (/category/{categorySlug}).
     */
    public function category(Request $request, string $categorySlug)
    {
        $categories = Cache::remember('active_categories', 86400, function () {
            return Category::where('status', 'active')
                ->withCount(['products' => fn ($q) => $q->where('status', 'active')])
                ->orderBy('display_order')
                ->get();
        });

        $activeCategory = $categories->first(function ($cat) use ($categorySlug) {
            return Str::slug((string) $cat->categories_name) === $categorySlug
                || Str::lower((string) $cat->categories_name) === Str::lower($categorySlug);
        });

        if (!$activeCategory) {
            abort(404);
        }

        $filters = $request->only(['brand', 'in_stock', 'collection', 'min_price', 'max_price', 'sort', 'search', 'spec']);
        $filters['category'] = $activeCategory->categories_name;
        $request->merge(['category' => $activeCategory->categories_name]);

        $perPage = min(48, max(6, (int) $request->get('per_page', 12)));
        $products = $this->productService->getActiveProducts($filters, $perPage);
        $activeProductCount = Cache::remember('products_active_count', 3600, fn () => Product::where('status', 'active')->count());
        $filterOptions = $this->productService->getFilterOptions($activeCategory->categories_name);
        $brands = $filterOptions['brands'];
        $specOptions = $filterOptions['specOptions'];

        return view('products.index', compact(
            'products',
            'categories',
            'activeProductCount',
            'brands',
            'specOptions',
            'activeCategory'
        ));
    }

    /**
     * Display a single product with related items.
     */
    public function show(Product $product)
    {
        $product->load(['category', 'images', 'specifications', 'activeVariants', 'approvedReviews.user']);
        $product->increment('view_count');

        // Record recently viewed products in session (max 8)
        $recentIds = collect(session('recently_viewed_products', []))
            ->reject(fn ($id) => (int) $id === (int) $product->id)
            ->prepend($product->id)
            ->take(8)
            ->values()
            ->all();
        session(['recently_viewed_products' => $recentIds]);

        $related = $this->productService->getRelatedProducts($product, 4);
        $recentlyViewed = $this->productService->getRecentlyViewedProducts([$product->id], 4);
        $canReviewOrderId = auth()->check()
            ? auth()->user()->firstUnreviewedVerifiedOrderId($product->id)
            : null;

        return view('products.show', compact('product', 'related', 'recentlyViewed', 'canReviewOrderId'));
    }

    /**
     * Search products with caching.
     */
    public function search(Request $request)
    {
        $query = trim((string) $request->get('query'));

        // AJAX suggestion endpoint
        if ($request->has('suggest')) {
            if (strlen($query) < 2) {
                return response()->json([]);
            }
            $products = Product::search($query)
                ->where('status', 'active')
                ->limit(10)
                ->get(['id', 'name']);
            return response()->json($products);
        }

        // Full search results – cache the results
        $version = \App\Services\CacheService::getProductCacheVersion();
        $cacheKey = 'search_v' . $version . '_' . md5($query . '_' . $request->get('page', 1));
        $products = Cache::remember($cacheKey, 1800, function () use ($query) {
            return Product::with('images')
                ->search($query)
                ->where('status', 'active')
                ->paginate(12);
        });

        return view('products.search', compact('products', 'query'));
    }

    /**
     * Clear product cache when product is updated/created.
     */
    public static function clearCache(): void
    {
        \App\Services\CacheService::clearProductCaches();
        Log::info('Product cache cleared');
    }
}
