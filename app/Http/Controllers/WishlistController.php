<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Services\CartService;
use App\Services\WishlistService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function __construct(
        protected WishlistService $wishlistService,
        protected CartService $cartService
    ) {}

    public function index()
    {
        $items = $this->wishlistService->getItems();
        return view('wishlist.index', compact('items'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'variant_id' => 'nullable|integer|exists:product_variants,id',
        ]);

        $result = $this->wishlistService->add(
            (int) $request->product_id,
            $request->filled('variant_id') ? (int) $request->variant_id : null
        );

        if ($request->expectsJson()) {
            return response()->json($result);
        }

        return back()->with($result['status'] === 'added' ? 'success' : 'info', $result['message']);
    }

    public function remove(Request $request, Product $product)
    {
        $result = $this->wishlistService->remove($product->id);

        if ($request->expectsJson()) {
            return response()->json($result);
        }

        return redirect()->route('wishlist.index')->with('success', $result['message']);
    }

    public function moveToCart(Request $request, Product $product)
    {
        if (!Auth::check()) {
            return redirect()->route('login', ['product_id' => $product->id])
                ->with('info', 'Please login to move saved products to your cart.');
        }

        $wishlistItem = Auth::user()->wishlists()->where('product_id', $product->id)->first();
        $variantId = $wishlistItem?->variant_id;

        try {
            $this->cartService->addItem(Auth::id(), $product->id, 1, $variantId);
            $this->wishlistService->remove($product->id);
            session(['cart_count' => Cart::getTotalItems(Auth::id())]);

            return redirect()->route('cart.index')
                ->with('success', "{$product->name} moved to your cart!");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
