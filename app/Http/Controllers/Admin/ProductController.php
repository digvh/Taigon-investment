<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Product;
use App\Models\Category;
use App\Services\ImageService;
use App\Services\CacheService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    protected ImageService $imageService;

    public function __construct(ImageService $imageService)
    {
        $this->imageService = $imageService;
    }

    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->has('search')) {
            $query->whereLike('name', "%{$request->search}%");
        }

        if ($request->has('category') && $request->category != 'all') {
            $query->where('category', $request->category);
        }

        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        $products = $query->orderBy('id', 'desc')->paginate(20);
        $categories = Category::where('status', 'active')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('status', 'active')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(ProductRequest $request)
    {
        try {
            $data = $request->validated();

            if ($request->hasFile('image')) {
                $path = $this->imageService->upload($request->file('image'));
                $data['image'] = $path;
            }

            /** @var \App\Models\Product $product */
            $product = Product::create($data);

            CacheService::clearProductCaches();

            Log::info('Product created', [
                'product_id' => $product->id,
                'admin_id'   => Auth::id()
            ]);

            return redirect()->route('admin.products.index')
                ->with('success', 'Product created successfully!');
        } catch (\Exception $e) {
            Log::error('Product creation failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to create product.')->withInput();
        }
    }

    public function show(Product $product)
    {
        return redirect()->route('admin.products.edit', $product);
    }

    public function edit(Product $product)
    {
        $categories = Category::where('status', 'active')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(ProductRequest $request, Product $product)
    {
        try {
            $data = $request->validated();

            if ($request->hasFile('image')) {
                if ($product->image) {
                    $this->imageService->delete($product->image);
                }
                $path = $this->imageService->upload($request->file('image'));
                $data['image'] = $path;
            }

            /** @var \App\Models\Product $product */
            $product->update($data);

            CacheService::clearProductCaches();

            Log::info('Product updated', [
                'product_id' => $product->id,
                'admin_id'   => Auth::id()
            ]);

            return redirect()->route('admin.products.index')
                ->with('success', 'Product updated successfully!');
        } catch (\Exception $e) {
            Log::error('Product update failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to update product.')->withInput();
        }
    }

    public function destroy(Product $product)
    {
        try {
            if ($product->image) {
                $this->imageService->delete($product->image);
            }
            $product->delete();

            CacheService::clearProductCaches();

            Log::info('Product deleted', [
                'product_id' => $product->id,
                'admin_id'   => Auth::id()
            ]);

            return redirect()->route('admin.products.index')
                ->with('success', 'Product deleted successfully!');
        } catch (\Exception $e) {
            Log::error('Product deletion failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to delete product.');
        }
    }

    public function lowStock()
    {
        $products = Product::lowStock(5)->orderBy('quantity')->paginate(20);
        return view('admin.products.low-stock', compact('products'));
    }

    public function restock(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
            'notes'   => 'nullable|string',
        ]);

        $oldQty = $product->quantity;
        $product->quantity += $request->quantity;
        $product->save();

        $product->stockMovements()->create([
            'quantity'          => $request->quantity,
            'type'              => 'in',
            'reference_type'    => 'restock',
            'notes'             => $request->notes,
            'previous_quantity' => $oldQty,
            'new_quantity'      => $product->quantity,
            'performed_by'      => Auth::id(),
        ]);

        CacheService::clearProductCaches();

        Log::info('Product restocked', [
            'product_id' => $product->id,
            'quantity'   => $request->quantity,
            'admin_id'   => Auth::id(),
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Stock updated successfully!');
    }
}
