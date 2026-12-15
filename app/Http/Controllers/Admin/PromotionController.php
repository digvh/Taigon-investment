<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Promotion;
use App\Services\CacheService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PromotionController extends Controller
{
    public function index()
    {
        $promotions = Promotion::withCount(['products', 'usages'])
            ->latest()
            ->paginate(20);

        return view('admin.promotions.index', compact('promotions'));
    }

    public function create()
    {
        $categories = Category::where('status', 'active')->orderBy('display_order')->get();
        $products = Product::where('status', 'active')->orderBy('name')->get(['id', 'name', 'category']);

        return view('admin.promotions.form', [
            'promotion' => null,
            'categories' => $categories,
            'products' => $products,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validatePromotion($request);
        $promotion = Promotion::create($data);

        if ($promotion->scope === Promotion::SCOPE_PRODUCT) {
            $promotion->products()->sync($request->input('product_ids', []));
        }

        CacheService::clearProductCaches();

        return redirect()->route('admin.promotions.index')
            ->with('success', "Promotion '{$promotion->name}' created!");
    }

    public function edit(Promotion $promotion)
    {
        $promotion->load('products:id');
        $categories = Category::where('status', 'active')->orderBy('display_order')->get();
        $products = Product::where('status', 'active')->orderBy('name')->get(['id', 'name', 'category']);

        return view('admin.promotions.form', compact('promotion', 'categories', 'products'));
    }

    public function update(Request $request, Promotion $promotion)
    {
        $data = $this->validatePromotion($request, $promotion->id);
        $promotion->update($data);

        if ($promotion->scope === Promotion::SCOPE_PRODUCT) {
            $promotion->products()->sync($request->input('product_ids', []));
        } else {
            $promotion->products()->detach();
        }

        CacheService::clearProductCaches();

        return redirect()->route('admin.promotions.index')
            ->with('success', "Promotion '{$promotion->name}' updated!");
    }

    public function toggle(Promotion $promotion)
    {
        $promotion->update(['is_active' => !$promotion->is_active]);
        CacheService::clearProductCaches();

        return back()->with('success', 'Promotion status updated.');
    }

    public function destroy(Promotion $promotion)
    {
        $promotion->delete();
        CacheService::clearProductCaches();

        return redirect()->route('admin.promotions.index')
            ->with('success', 'Promotion deleted.');
    }

    protected function validatePromotion(Request $request, ?int $ignoreId = null): array
    {
        $normalizedCode = $request->filled('code')
            ? strtoupper(trim((string) $request->input('code')))
            : null;
        $request->merge(['code' => $normalizedCode]);

        $maxValRule = $request->input('discount_type') === Promotion::TYPE_PERCENTAGE ? 'max:100' : 'max:99999999';

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'code' => ['nullable', 'string', 'max:64', 'alpha_dash', Rule::unique('promotions', 'code')->ignore($ignoreId)],
            'description' => 'nullable|string|max:1000',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => ['required', 'numeric', 'gt:0', $maxValRule],
            'scope' => 'required|in:all,category,product',
            'target_category' => 'nullable|required_if:scope,category|string|exists:categore,categories_name',
            'product_ids' => 'nullable|required_if:scope,product|array',
            'product_ids.*' => 'integer|exists:products,id',
            'min_order_amount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'per_customer_limit' => 'nullable|integer|min:1',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['target_category'] = $validated['scope'] === Promotion::SCOPE_CATEGORY
            ? $validated['target_category']
            : null;

        return collect($validated)->except('product_ids')->all();
    }
}
