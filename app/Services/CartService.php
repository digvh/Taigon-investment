<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;

class CartService
{
    public function getCartData(int $userId)
    {
        $items = Cart::with('product')
            ->where('user_id', $userId)
            ->get();

        $total = $items->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        return ['items' => $items, 'total' => $total];
    }

    public function addItem(int $userId, int $productId, int $quantity)
    {
        $product = Product::findOrFail($productId);

        if ($product->quantity < $quantity) {
            throw new \Exception('Not enough stock available.');
        }

        $cartItem = Cart::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $quantity;
            if ($product->quantity < $newQuantity) {
                throw new \Exception('Not enough stock available.');
            }
            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            Cart::create([
                'user_id' => $userId,
                'product_id' => $productId,
                'quantity' => $quantity,
            ]);
        }

        Cache::forget('cart_' . $userId);
    }

    public function updateQuantity(Cart $cart, int $quantity)
    {
        $product = $cart->product;
        if ($product->quantity < $quantity) {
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
