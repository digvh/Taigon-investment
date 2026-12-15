<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Promotion;
use App\Models\PromotionUsage;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class PromotionService
{
    public function getActiveAutomaticPromotions(): Collection
    {
        return Cache::remember('active_automatic_promotions', 1800, function () {
            return Promotion::with('products:id')
                ->currentlyActive()
                ->automatic()
                ->get();
        });
    }

    public function bestAutomaticPromotionForProduct(Product $product, ?float $basePrice = null): ?array
    {
        $price = $basePrice ?? $product->effective_price;
        if ($price <= 0) {
            return null;
        }

        $best = null;
        $bestDiscount = 0.0;

        foreach ($this->getActiveAutomaticPromotions() as $promo) {
            if (!$promo->appliesToProduct($product)) {
                continue;
            }
            $discount = $promo->computeDiscountForAmount($price);
            if ($discount > $bestDiscount) {
                $bestDiscount = $discount;
                $best = [
                    'promotion' => $promo,
                    'discount' => $discount,
                    'final_price' => round(max(0.0, $price - $discount), 2),
                ];
            }
        }

        return $best;
    }

    public function validateAndCalculateCoupon(string $code, Collection $cartItems, int $userId, bool $lockForUpdate = false): array
    {
        $normalized = strtoupper(trim($code));
        if ($normalized === '') {
            throw new \RuntimeException('Please enter a coupon code.');
        }

        $query = Promotion::with('products:id')
            ->whereRaw('UPPER(code) = ?', [$normalized]);

        if ($lockForUpdate) {
            $query->lockForUpdate();
        }

        $promotion = $query->first();

        if (!$promotion || !$promotion->isWithinDateWindow()) {
            throw new \RuntimeException('Coupon code is invalid or expired.');
        }

        if ($promotion->usage_limit !== null && $promotion->used_count >= $promotion->usage_limit) {
            throw new \RuntimeException('This coupon has reached its maximum usage limit.');
        }

        if ($promotion->per_customer_limit !== null) {
            $customerUses = PromotionUsage::where('promotion_id', $promotion->id)
                ->where('user_id', $userId)
                ->count();
            if ($customerUses >= $promotion->per_customer_limit) {
                throw new \RuntimeException('You have reached the usage limit for this coupon.');
            }
        }

        $cartSubtotal = 0.0;
        $eligibleSubtotal = 0.0;

        foreach ($cartItems as $item) {
            $product = $item->product;
            if (!$product) {
                continue;
            }
            $unitPrice = isset($item->variant) && $item->variant
                ? (float) $item->variant->price
                : $product->promotional_price;

            $lineTotal = $unitPrice * (int) $item->quantity;
            $cartSubtotal += $lineTotal;

            if ($promotion->appliesToProduct($product)) {
                $eligibleSubtotal += $lineTotal;
            }
        }

        if ($eligibleSubtotal <= 0) {
            throw new \RuntimeException('This coupon does not apply to any items in your cart.');
        }

        if ($promotion->min_order_amount !== null && $cartSubtotal < (float) $promotion->min_order_amount) {
            throw new \RuntimeException(
                'Minimum order amount of TShs ' . number_format((float) $promotion->min_order_amount, 0) . ' required for this coupon.'
            );
        }

        $discount = $promotion->computeDiscountForAmount($eligibleSubtotal);
        $discount = round(min($cartSubtotal, $discount), 2);

        return [
            'promotion' => $promotion,
            'cart_subtotal' => round($cartSubtotal, 2),
            'eligible_subtotal' => round($eligibleSubtotal, 2),
            'discount' => $discount,
        ];
    }

    public function calculateCartSummary(Collection $cartItems, ?int $userId = null, ?string $couponCode = null): array
    {
        $subtotal = 0.0;
        foreach ($cartItems as $item) {
            $product = $item->product;
            if (!$product) {
                continue;
            }
            $unitPrice = isset($item->variant) && $item->variant
                ? (float) $item->variant->price
                : $product->promotional_price;
            $subtotal += $unitPrice * (int) $item->quantity;
        }

        $subtotal = round($subtotal, 2);
        $discount = 0.0;
        $promotion = null;
        $couponError = null;

        if ($couponCode && $userId) {
            try {
                $result = $this->validateAndCalculateCoupon($couponCode, $cartItems, $userId, false);
                $promotion = $result['promotion'];
                $discount = $result['discount'];
            } catch (\RuntimeException $e) {
                $couponError = $e->getMessage();
            }
        }

        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => round(max(0.0, $subtotal - $discount), 2),
            'promotion' => $promotion,
            'coupon_error' => $couponError,
        ];
    }
}
