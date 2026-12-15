<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductSpecification;
use App\Models\ProductVariant;
use App\Services\CacheService;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    protected ImageService $imageService;

    public function __construct(ImageService $imageService)
    {
        $this->imageService = $imageService;
    }

    public function index(Request $request)
    {
        $query = Product::with(['category', 'images', 'variants']);

        if ($request->filled('search')) {
            $query->search(trim((string) $request->search));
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
        $categories = Category::where('status', 'active')->orderBy('display_order')->get();
        $specTemplates = ProductSpecification::allTemplates();
        return view('admin.products.create', compact('categories', 'specTemplates'));
    }

    public function store(ProductRequest $request)
    {
        try {
            $data = $request->validated();

            if ($request->hasFile('image')) {
                $data['image'] = $this->imageService->upload($request->file('image'));
            }

            $product = DB::transaction(function () use ($data, $request) {
                $product = Product::create($data);

                $updates = [];
                if (empty($product->sku)) {
                    $updates['sku'] = 'TGN-' . str_pad((string) $product->id, 5, '0', STR_PAD_LEFT);
                }
                if (empty($product->slug)) {
                    $updates['slug'] = Str::slug($product->name ?: 'product') . '-' . $product->id;
                }
                if (!empty($updates)) {
                    $product->update($updates);
                }

                $this->syncGalleryImages($product, $request);
                $this->syncSpecifications($product, $request);
                $this->syncVariants($product, $request);

                return $product;
            });

            CacheService::clearProductCaches();

            Log::info('Product created', [
                'product_id' => $product->id,
                'admin_id' => Auth::id(),
            ]);

            return redirect()->route('admin.products.index')
                ->with('success', 'Product created successfully!');
        } catch (\Exception $e) {
            Log::error('Product creation failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to create product: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Product $product)
    {
        return redirect()->route('admin.products.edit', $product);
    }

    public function edit(Product $product)
    {
        $product->load(['images', 'specifications', 'variants']);
        $categories = Category::where('status', 'active')->orderBy('display_order')->get();
        $specTemplates = ProductSpecification::allTemplates();
        return view('admin.products.edit', compact('product', 'categories', 'specTemplates'));
    }

    public function update(ProductRequest $request, Product $product)
    {
        try {
            $data = $request->validated();

            if ($request->hasFile('image')) {
                if ($product->image) {
                    $this->imageService->delete($product->image);
                }
                $data['image'] = $this->imageService->upload($request->file('image'));
            }

            DB::transaction(function () use ($product, $data, $request) {
                if (empty($data['sku']) && empty($product->sku)) {
                    $data['sku'] = 'TGN-' . str_pad((string) $product->id, 5, '0', STR_PAD_LEFT);
                }
                if (empty($product->slug)) {
                    $data['slug'] = Str::slug($data['name'] ?? $product->name) . '-' . $product->id;
                }

                $product->update($data);
                $this->syncGalleryImages($product, $request);
                $this->syncSpecifications($product, $request);
                $this->syncVariants($product, $request);
            });

            CacheService::clearProductCaches();

            Log::info('Product updated', [
                'product_id' => $product->id,
                'admin_id' => Auth::id(),
            ]);

            return redirect()->route('admin.products.index')
                ->with('success', 'Product updated successfully!');
        } catch (\Exception $e) {
            Log::error('Product update failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to update product: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Product $product)
    {
        try {
            if ($product->image) {
                $this->imageService->delete($product->image);
            }
            foreach ($product->images as $img) {
                $this->imageService->delete($img->image_path);
            }
            $product->delete();

            CacheService::clearProductCaches();

            Log::info('Product deleted', [
                'product_id' => $product->id,
                'admin_id' => Auth::id(),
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
            'notes' => 'nullable|string',
        ]);

        $oldQty = $product->quantity;
        $product->quantity += $request->quantity;
        $product->save();

        $product->stockMovements()->create([
            'quantity' => $request->quantity,
            'type' => 'in',
            'reference_type' => 'restock',
            'notes' => $request->notes,
            'previous_quantity' => $oldQty,
            'new_quantity' => $product->quantity,
            'performed_by' => Auth::id(),
        ]);

        CacheService::clearProductCaches();

        Log::info('Product restocked', [
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'admin_id' => Auth::id(),
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Stock updated successfully!');
    }

    protected function syncGalleryImages(Product $product, ProductRequest $request): void
    {
        if ($request->filled('remove_image_ids')) {
            $toDelete = ProductImage::where('product_id', $product->id)
                ->whereIn('id', $request->remove_image_ids)
                ->get();
            foreach ($toDelete as $img) {
                $this->imageService->delete($img->image_path);
                $img->delete();
            }
        }

        if ($request->hasFile('gallery_images')) {
            $nextOrder = (int) $product->images()->max('sort_order') + 1;
            foreach ($request->file('gallery_images') as $file) {
                $path = $this->imageService->upload($file);
                $product->images()->create([
                    'image_path' => $path,
                    'alt_text' => $product->name,
                    'is_primary' => false,
                    'sort_order' => $nextOrder++,
                ]);
            }
        }
    }

    protected function syncSpecifications(Product $product, ProductRequest $request): void
    {
        $product->specifications()->delete();
        $sortOrder = 0;

        foreach ((array) $request->input('specs', []) as $key => $spec) {
            $value = trim((string) ($spec['value'] ?? ''));
            $label = trim((string) ($spec['label'] ?? Str::headline((string) $key)));
            if ($value === '') {
                continue;
            }
            $product->specifications()->create([
                'spec_key' => Str::slug((string) $key, '_'),
                'spec_label' => $label,
                'spec_value' => $value,
                'sort_order' => $sortOrder++,
            ]);
        }

        foreach ((array) $request->input('custom_specs', []) as $spec) {
            $label = trim((string) ($spec['label'] ?? ''));
            $value = trim((string) ($spec['value'] ?? ''));
            if ($label === '' || $value === '') {
                continue;
            }
            $product->specifications()->create([
                'spec_key' => Str::slug($label, '_'),
                'spec_label' => $label,
                'spec_value' => $value,
                'sort_order' => $sortOrder++,
            ]);
        }
    }

    protected function syncVariants(Product $product, ProductRequest $request): void
    {
        $incomingVariants = array_values(array_filter((array) $request->input('variants', []), function ($v) {
            return trim((string) ($v['name'] ?? '')) !== '';
        }));

        if (empty($incomingVariants)) {
            if ($request->has('variants_submitted')) {
                $product->variants()->delete();
            }
            return;
        }

        $keptIds = [];
        $totalVariantStock = 0;

        foreach ($incomingVariants as $idx => $variantData) {
            $name = trim((string) $variantData['name']);
            $price = isset($variantData['price']) && $variantData['price'] !== '' ? (float) $variantData['price'] : (float) $product->price;
            $stock = isset($variantData['stock_quantity']) && $variantData['stock_quantity'] !== '' ? (int) $variantData['stock_quantity'] : 0;
            $sku = trim((string) ($variantData['sku'] ?? ''));
            if ($sku === '') {
                $sku = ($product->sku ?: ('TGN-' . $product->id)) . '-V' . ($idx + 1);
            }

            $variantId = !empty($variantData['id']) ? (int) $variantData['id'] : null;
            $variant = $variantId
                ? ProductVariant::where('product_id', $product->id)->where('id', $variantId)->first()
                : null;

            if ($variant) {
                $variant->update([
                    'name' => $name,
                    'sku' => $sku,
                    'price' => $price,
                    'stock_quantity' => $stock,
                    'is_active' => true,
                ]);
            } else {
                $variant = $product->variants()->create([
                    'name' => $name,
                    'sku' => $sku,
                    'price' => $price,
                    'stock_quantity' => $stock,
                    'is_active' => true,
                ]);
            }

            $keptIds[] = $variant->id;
            $totalVariantStock += $stock;
        }

        $product->variants()->whereNotIn('id', $keptIds)->delete();
        $product->update(['quantity' => $totalVariantStock]);
    }
}
