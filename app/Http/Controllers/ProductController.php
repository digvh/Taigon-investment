<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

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
        $filters = $request->only(['category', 'min_price', 'max_price', 'sort']);
        $perPage = $request->get('per_page', 12);

        $products = $this->productService->getActiveProducts($filters, $perPage);
        $categories = Cache::remember('active_categories', 86400, function () {
            return \App\Models\Category::where('status', 'active')
                ->orderBy('display_order')
                ->get();
        });

        if ($request->ajax()) {
            return response()->json([
                'html' => view('partials.product-list', compact('products'))->render(),
                'pagination' => $products->links()->toHtml(),
                'total' => $products->total(),
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
            ]);
        }

        return view('products.index', compact('products', 'categories'));
    }

    /**
     * Display a single product with related items.
     */
    public function show(Product $product)
    {
        $product->load('category');
        $related = $this->productService->getRelatedProducts($product, 4);

        return view('products.show', compact('product', 'related'));
    }

    /**
     * Search products with caching.
     */
    public function search(Request $request)
    {
        $query = trim($request->get('query'));

        // AJAX suggestion endpoint
        if ($request->has('suggest')) {
            if (strlen($query) < 2) {
                return response()->json([]);
            }
            $products = Product::where('name', 'LIKE', "%{$query}%")
                ->where('status', 'active')
                ->limit(10)
                ->get(['id', 'name']);
            return response()->json($products);
        }

        // Full search results – cache the results
        $cacheKey = 'search_' . md5($query . '_' . $request->get('page', 1));
        $products = Cache::remember($cacheKey, 1800, function () use ($query) {
            return Product::where(function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                  ->orWhere('description', 'LIKE', "%{$query}%");
            })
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
        Cache::flush();
        Log::info('Product cache cleared');
    }
}
