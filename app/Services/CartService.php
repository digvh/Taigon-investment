<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Cache;

class CartService
{
    public function getCartData(int $userId)
    {
        $items = Cart::with(['product.images', 'variant'])
            ->where('user_id', $userId)
            ->get();

        $total = $items->sum(function ($item) {
            return $item->quantity * $item->unit_price;
        });

        return ['items' => $items, 'total' => $total];
    }

    public function addItem(int $userId, int $productId, int $quantity, ?int $variantId = null)
    {
        $product = Product::findOrFail($productId);
        if ($product->status !== 'active') {
            throw new \Exception('This product is currently unavailable.');
        }
        $variant = null;

        if ($variantId !== null) {
            $variant = ProductVariant::where('id', $variantId)
                ->where('product_id', $product->id)
                ->where('is_active', true)
                ->firstOrFail();
        }

        $availableStock = $variant ? $variant->stock_quantity : $product->quantity;
        if ($availableStock < $quantity) {
            throw new \Exception('Not enough stock available.');
        }

        $cartQuery = Cart::where('user_id', $userId)
            ->where('product_id', $productId);

        if ($variantId !== null) {
            $cartQuery->where('variant_id', $variantId);
        } else {
            $cartQuery->whereNull('variant_id');
        }

        $cartItem = $cartQuery->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $quantity;
            if ($availableStock < $newQuantity) {
                throw new \Exception('Not enough stock available.');
            }
            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            Cart::create([
                'user_id' => $userId,
                'product_id' => $productId,
                'variant_id' => $variantId,
                'quantity' => $quantity,
            ]);
        }

        Cache::forget('cart_' . $userId);
    }

    public function updateQuantity(Cart $cart, int $quantity)
    {
        $availableStock = $cart->variant ? $cart->variant->stock_quantity : $cart->product->quantity;
        if ($availableStock < $quantity) {
            throw new \Exception('Not enough stock available.');
        }
        $cart->update(['quantity' => $quantity]);
        Cache::forget('cart_' . $cart->user_id);
    }

    public function removeItem(Cart $cart)
    {
        $cart->delete();
        Cache::forget('cart_' . $cart->user_id);
    }

    public function clearCart(int $userId)
    {
        Cart::where('user_id', $userId)->delete();
        Cache::forget('cart_' . $userId);
    }
}
