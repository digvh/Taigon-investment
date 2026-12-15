<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CompareController extends Controller
{
    public const MAX_COMPARE = 4;

    public function index()
    {
        $ids = collect(session('compare_products', []))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->take(self::MAX_COMPARE)
            ->values();

        $products = collect();
        if ($ids->isNotEmpty()) {
            $fetched = Product::with(['images', 'specifications', 'activeVariants'])
                ->whereIn('id', $ids)
                ->where('status', 'active')
                ->get()
                ->keyBy('id');

            $products = $ids->map(fn ($id) => $fetched->get($id))->filter()->values();
        }

        // Build unified specification rows across all compared products
        $specRows = [];
        foreach ($products as $product) {
            foreach ($product->specifications as $spec) {
                if (!isset($specRows[$spec->spec_key])) {
                    $specRows[$spec->spec_key] = $spec->spec_label;
                }
            }
        }

        return view('compare.index', compact('products', 'specRows'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
        ]);

        $productId = (int) $request->product_id;
        $ids = collect(session('compare_products', []))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        if (in_array($productId, $ids, true)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'exists',
                    'count' => count($ids),
                    'ids' => $ids,
                    'message' => 'Product is already in your comparison list.',
                ]);
            }

            return redirect()->route('compare.index')
                ->with('info', 'Product is already in your comparison list.');
        }

        if (count($ids) >= self::MAX_COMPARE) {
            $message = 'You can compare up to ' . self::MAX_COMPARE . ' products at a time. Remove one first.';
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'limit',
                    'count' => count($ids),
                    'ids' => $ids,
                    'message' => $message,
                ], 422);
            }

            return back()->with('warning', $message);
        }

        $ids[] = $productId;
        session(['compare_products' => $ids]);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'added',
                'count' => count($ids),
                'ids' => $ids,
                'message' => 'Product added to comparison (' . count($ids) . '/' . self::MAX_COMPARE . ').',
            ]);
        }

        return back()->with('success', 'Product added to comparison (' . count($ids) . '/' . self::MAX_COMPARE . ').');
    }

    public function remove(Request $request, Product $product)
    {
        $ids = collect(session('compare_products', []))
            ->map(fn ($id) => (int) $id)
            ->reject(fn ($id) => $id === (int) $product->id)
            ->values()
            ->all();

        session(['compare_products' => $ids]);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'removed',
                'count' => count($ids),
                'ids' => $ids,
                'message' => 'Product removed from comparison.',
            ]);
        }

        return redirect()->route('compare.index')
            ->with('success', 'Product removed from comparison.');
    }

    public function clear(Request $request)
    {
        session()->forget('compare_products');

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'cleared',
                'count' => 0,
                'ids' => [],
                'message' => 'Comparison list cleared.',
            ]);
        }

        return redirect()->route('compare.index')
            ->with('success', 'Comparison list cleared.');
    }
}
