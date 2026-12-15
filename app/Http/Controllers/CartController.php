<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Services\CartService;
use App\Services\PromotionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    /**
     * Display the shopping cart.
     */
    public function index(PromotionService $promotionService)
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        if (!$user) {
            return view('cart.index', [
                'cartItems' => collect(),
                'total' => 0,
                'summary' => ['subtotal' => 0, 'discount' => 0, 'total' => 0, 'promotion' => null, 'coupon_error' => null],
            ]);
        }

        $cartData = $this->cartService->getCartData($user->id);
        $summary = $promotionService->calculateCartSummary(
            $cartData['items'],
            $user->id,
            session('applied_coupon_code')
        );

        if ($summary['coupon_error']) {
            session()->forget('applied_coupon_code');
        }

        return view('cart.index', [
            'cartItems' => $cartData['items'],
            'total' => $summary['total'],
            'summary' => $summary,
        ]);
    }

    public function applyCoupon(Request $request, PromotionService $promotionService)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to apply a coupon code.');
        }

        $request->validate([
            'coupon_code' => 'required|string|max:64',
        ]);

        $cartData = $this->cartService->getCartData(Auth::id());
        if ($cartData['items']->isEmpty()) {
            return back()->with('error', 'Add items to your cart before applying a coupon.');
        }

        try {
            $result = $promotionService->validateAndCalculateCoupon(
                (string) $request->coupon_code,
                $cartData['items'],
                Auth::id(),
                false
            );
            session(['applied_coupon_code' => $result['promotion']->code]);

            return back()->with('success', "Coupon {$result['promotion']->code} applied! Discount: TShs " . number_format($result['discount'], 0));
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function removeCoupon()
    {
        session()->forget('applied_coupon_code');
        return back()->with('info', 'Coupon removed.');
    }

    /**
     * Add an item to the cart.
     */
    public function add(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Please login to add items to your cart.');
        }

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'nullable|integer|exists:product_variants,id',
            'quantity' => 'required|integer|min:1',
        ]);

        try {
            $this->cartService->addItem(
                Auth::id(),
                (int) $request->product_id,
                (int) $request->quantity,
                $request->filled('variant_id') ? (int) $request->variant_id : null
            );
            session(['cart_count' => Cart::getTotalItems(Auth::id())]);

            return redirect()->route('cart.index')
                ->with('success', 'Product added to cart!');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Update cart item quantity.
     */
    public function update(Request $request, Cart $cartItem)
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Please login to update your cart.');
        }

        $this->authorize('update', $cartItem);

        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        try {
            $this->cartService->updateQuantity($cartItem, (int)$request->quantity);
            session(['cart_count' => Cart::getTotalItems(Auth::id())]);
            return redirect()->route('cart.index')
                ->with('success', 'Cart updated!');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove an item from the cart.
     */
    public function remove(Cart $cartItem)
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Please login to remove items from your cart.');
        }

        $this->authorize('delete', $cartItem);

        $this->cartService->removeItem($cartItem);
        session(['cart_count' => Cart::getTotalItems(Auth::id())]);
        return redirect()->route('cart.index')
            ->with('success', 'Item removed from cart.');
    }

    /**
     * Clear the entire cart.
     */
    public function clear()
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Please login to clear your cart.');
        }

        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        if ($user) {
            $this->cartService->clearCart($user->id);
            session(['cart_count' => 0]);
        }

        return redirect()->route('cart.index')
            ->with('success', 'Cart cleared.');
    }
}
