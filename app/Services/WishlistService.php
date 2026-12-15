<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Wishlist;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class WishlistService
{
    public const SESSION_KEY = 'guest_wishlist';

    public function getItems(): Collection
    {
        if (Auth::check()) {
            return Wishlist::with(['product.images', 'variant'])
                ->where('user_id', Auth::id())
                ->latest()
                ->get()
                ->filter(fn ($w) => $w->product !== null)
                ->values();
        }

        $guestItems = collect(session(self::SESSION_KEY, []));
        if ($guestItems->isEmpty()) {
            return collect();
        }

        $productIds = $guestItems->pluck('product_id')->map(fn ($id) => (int) $id)->unique();
        $products = Product::with(['images', 'activeVariants'])
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        $variantIds = $guestItems->pluck('variant_id')->filter()->map(fn ($id) => (int) $id)->unique();
        $variants = $variantIds->isNotEmpty()
            ? ProductVariant::whereIn('id', $variantIds)->get()->keyBy('id')
            : collect();

        return $guestItems->map(function ($entry) use ($products, $variants) {
            $product = $products->get((int) ($entry['product_id'] ?? 0));
            if (!$product) {
                return null;
            }
            $variant = !empty($entry['variant_id']) ? $variants->get((int) $entry['variant_id']) : null;
            return (object) [
                'id' => $product->id,
                'product_id' => $product->id,
                'variant_id' => $variant?->id,
                'product' => $product,
                'variant' => $variant,
            ];
        })->filter()->values();
    }

    public function getCount(): int
    {
        if (Auth::check()) {
            return Wishlist::where('user_id', Auth::id())->count();
        }

        return count(session(self::SESSION_KEY, []));
    }

    public function getWishlistedProductIds(): array
    {
        if (Auth::check()) {
            return Wishlist::where('user_id', Auth::id())
                ->pluck('product_id')
                ->map(fn ($id) => (int) $id)
                ->all();
        }

        return collect(session(self::SESSION_KEY, []))
            ->pluck('product_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    public function add(int $productId, ?int $variantId = null): array
    {
        Product::findOrFail($productId);

        if ($variantId !== null) {
            ProductVariant::where('id', $variantId)->where('product_id', $productId)->firstOrFail();
        }

        if (Auth::check()) {
            $existing = Wishlist::where('user_id', Auth::id())
                ->where('product_id', $productId)
                ->first();

            if ($existing) {
                if ($variantId !== null && (int) $existing->variant_id !== $variantId) {
                    $existing->update(['variant_id' => $variantId]);
                }
                return [
                    'status' => 'exists',
                    'count' => $this->getCount(),
                    'message' => 'Product is already in your wishlist.',
                ];
            }

            Wishlist::create([
                'user_id' => Auth::id(),
                'product_id' => $productId,
                'variant_id' => $variantId,
            ]);

            return [
                'status' => 'added',
                'count' => $this->getCount(),
                'message' => 'Saved to your wishlist!',
            ];
        }

        $items = session(self::SESSION_KEY, []);
        foreach ($items as $item) {
            if ((int) ($item['product_id'] ?? 0) === $productId) {
                return [
                    'status' => 'exists',
                    'count' => count($items),
                    'message' => 'Product is already in your wishlist.',
                ];
            }
        }

        $items[] = [
            'product_id' => $productId,
            'variant_id' => $variantId,
        ];
        session([self::SESSION_KEY => $items]);

        return [
            'status' => 'added',
            'count' => count($items),
            'message' => 'Saved to your wishlist!',
        ];
    }

    public function remove(int $productId): array
    {
        if (Auth::check()) {
            Wishlist::where('user_id', Auth::id())
                ->where('product_id', $productId)
                ->delete();

            return [
                'status' => 'removed',
                'count' => $this->getCount(),
                'message' => 'Removed from your wishlist.',
            ];
        }

        $items = collect(session(self::SESSION_KEY, []))
            ->reject(fn ($item) => (int) ($item['product_id'] ?? 0) === $productId)
            ->values()
            ->all();

        session([self::SESSION_KEY => $items]);

        return [
            'status' => 'removed',
            'count' => count($items),
            'message' => 'Removed from your wishlist.',
        ];
    }

    public function syncGuestWishlistToUser(int $userId): void
    {
        $guestItems = session(self::SESSION_KEY, []);
        if (empty($guestItems)) {
            return;
        }

        $productIds = collect($guestItems)->pluck('product_id')->map(fn ($id) => (int) $id)->unique();
        $validProductIds = Product::whereIn('id', $productIds)->pluck('id')->all();

        foreach ($guestItems as $item) {
            $productId = (int) ($item['product_id'] ?? 0);
            if (!in_array($productId, $validProductIds, true)) {
                continue;
            }

            $variantId = !empty($item['variant_id']) ? (int) $item['variant_id'] : null;
            if ($variantId !== null && !ProductVariant::where('id', $variantId)->where('product_id', $productId)->exists()) {
                $variantId = null;
            }

            Wishlist::firstOrCreate(
                ['user_id' => $userId, 'product_id' => $productId],
                ['variant_id' => $variantId]
            );
        }

        session()->forget(self::SESSION_KEY);
    }
}
