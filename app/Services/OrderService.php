<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\ProductVariant;
use App\Models\PromotionUsage;
use App\Models\StockMovement;
use App\Events\OrderCreated;
use App\Events\OrderStatusChanged;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Collection;

class OrderService
{
    protected NotificationService $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function createOrder(int $userId, array $orderData, Collection $cartItems): Order
    {
        DB::beginTransaction();
        try {
            // Validate stock and lock product/variant rows before creating order items
            $lockedProducts = [];
            $lockedVariants = [];
            $subtotal = 0;
            foreach ($cartItems as $item) {
                $product = Product::where('id', $item->product_id)->lockForUpdate()->firstOrFail();
                $variant = null;

                if (!empty($item->variant_id)) {
                    $variant = ProductVariant::where('id', $item->variant_id)
                        ->where('product_id', $product->id)
                        ->lockForUpdate()
                        ->firstOrFail();
                    if ($variant->stock_quantity < $item->quantity) {
                        throw new \RuntimeException("Insufficient stock for {$product->name} ({$variant->name}). Available: {$variant->stock_quantity}");
                    }
                    $lockedVariants[$item->id] = $variant;
                    $unitPrice = (float) $variant->price;
                } else {
                    if ($product->quantity < $item->quantity) {
                        throw new \RuntimeException("Insufficient stock for {$product->name}. Available: {$product->quantity}");
                    }
                    $unitPrice = $product->promotional_price;
                }

                $lockedProducts[$item->product_id] = $product;
                $subtotal += $unitPrice * $item->quantity;
            }

            // Re-validate coupon server-side with row lock (never trust browser discount values)
            $promotion = null;
            $couponCode = null;
            $discountAmount = 0.0;

            if (!empty($orderData['coupon_code'])) {
                $promoResult = app(PromotionService::class)->validateAndCalculateCoupon(
                    (string) $orderData['coupon_code'],
                    $cartItems,
                    $userId,
                    true
                );
                $promotion = $promoResult['promotion'];
                $couponCode = $promotion->code;
                $discountAmount = $promoResult['discount'];
            }

            $deliveryZone = app(DeliveryZoneService::class)->resolveZone(
                !empty($orderData['delivery_zone_id']) ? (int) $orderData['delivery_zone_id'] : null,
                $orderData['city'] ?? null,
                $orderData['state'] ?? null
            );
            $deliveryFee = $deliveryZone ? round((float) $deliveryZone->fee, 2) : 0.0;
            $estimatedDeliveryDate = $deliveryZone
                ? $deliveryZone->estimatedDateFrom(now())->toDateString()
                : now()->addWeekdays(2)->toDateString();

            $total = round(max(0.0, $subtotal - $discountAmount) + $deliveryFee, 2);

            $explicitPaymentMethod = $orderData['payment_method'] ?? null;
            if ($explicitPaymentMethod) {
                $paymentMethod = $explicitPaymentMethod;
            } else {
                $maxCod = config('payments.cod.max_amount');
                $codAllowed = config('payments.cod.enabled', true) && ($maxCod === null || $total <= (float) $maxCod);
                $paymentMethod = $codAllowed ? Payment::METHOD_COD : Payment::METHOD_MOBILE_MONEY;
            }

            if ($paymentMethod === Payment::METHOD_COD) {
                if (!config('payments.cod.enabled', true)) {
                    throw new \RuntimeException('Cash on Delivery is currently disabled.');
                }
                $maxCod = config('payments.cod.max_amount');
                if ($maxCod !== null && $total > (float) $maxCod) {
                    throw new \RuntimeException(
                        'Cash on Delivery is only permitted for orders up to TShs ' . number_format((float) $maxCod, 0) . '.'
                    );
                }
            }

            // Create order
            $order = Order::create([
                'user_id' => $userId,
                'promotion_id' => $promotion?->id,
                'coupon_code' => $couponCode,
                'payment_method' => $paymentMethod,
                'payment_status' => 'pending',
                'delivery_zone_id' => $deliveryZone?->id,
                'delivery_fee' => $deliveryFee,
                'tracking_id' => $this->generateTrackingId(),
                'first_name' => $orderData['first_name'],
                'last_name' => $orderData['last_name'],
                'email' => $orderData['email'],
                'phone' => $orderData['phone'],
                'city' => $orderData['city'],
                'state' => $orderData['state'],
                'address' => $orderData['address'],
                'order_status' => Order::STATUS_PENDING,
                'order_date' => now(),
                'estimated_delivery_date' => $estimatedDeliveryDate,
                'subtotal_amount' => round($subtotal, 2),
                'discount_amount' => $discountAmount,
                'total_amount' => $total,
                'notification_method' => $orderData['notification_method'] ?? 'email',
                'notes' => $orderData['notes'] ?? null,
            ]);

            $order->statusHistories()->create([
                'old_status' => null,
                'new_status' => Order::STATUS_PENDING,
                'notes' => $deliveryZone
                    ? "Order placed ({$deliveryZone->name} - Fee: TShs " . number_format($deliveryFee, 0) . ')'
                    : 'Order placed',
                'changed_by' => (string) $userId,
                'changed_at' => now(),
            ]);

            if ($promotion) {
                $promotion->increment('used_count');
                PromotionUsage::create([
                    'promotion_id' => $promotion->id,
                    'user_id' => $userId,
                    'order_id' => $order->id,
                    'discount_amount' => $discountAmount,
                ]);
            }

            // Create order items & update stock atomically
            foreach ($cartItems as $item) {
                $product = $lockedProducts[$item->product_id];
                $variant = $lockedVariants[$item->id] ?? null;
                $unitPrice = $variant ? (float) $variant->price : $product->promotional_price;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'variant_id' => $variant?->id,
                    'variant_name' => $variant?->name,
                    'quantity' => $item->quantity,
                    'price' => $unitPrice,
                ]);

                if ($variant) {
                    $variant->stock_quantity = max(0, $variant->stock_quantity - $item->quantity);
                    $variant->save();
                }

                $oldQty = $product->quantity;
                $product->quantity = max(0, $product->quantity - $item->quantity);
                $product->sales_count = (int) $product->sales_count + $item->quantity;
                $product->save();

                StockMovement::create([
                    'product_id' => $product->id,
                    'quantity' => $item->quantity,
                    'type' => 'out',
                    'reference_type' => 'order',
                    'reference_id' => $order->id,
                    'notes' => "Order #{$order->id} - {$product->name}" . ($variant ? " ({$variant->name})" : ''),
                    'previous_quantity' => $oldQty,
                    'new_quantity' => $product->quantity,
                    'performed_by' => $userId,
                ]);
            }

            // Clear cart
            $cartService = app(CartService::class);
            $cartService->clearCart($userId);

            // Initiate pending payment transaction (never auto-marked paid)
            app(PaymentService::class)->initiatePayment(
                $order,
                $paymentMethod,
                $orderData['payment_channel'] ?? null,
                $orderData['payer_phone'] ?? $order->phone
            );

            DB::commit();

            // Fire event for email notification (async)
            try {
                event(new OrderCreated($order));
            } catch (\Exception $e) {
                Log::warning('OrderCreated event failed, skipping: ' . $e->getMessage());
            }

            // Send WhatsApp/SMS notifications if requested
            $this->sendOrderNotifications($order);

            Log::info('Order created successfully', ['order_id' => $order->id, 'user_id' => $userId]);

            return $order;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Order creation failed: ' . $e->getMessage(), ['user_id' => $userId]);
            throw $e;
        }
    }

    protected function sendOrderNotifications(Order $order): void
    {
        $method = $order->notification_method ?? 'email';

        if ($method === 'email' || $method === 'both') {
            $this->notificationService->sendOrderConfirmationEmail($order);
        }

        if ($method === 'whatsapp' || $method === 'both') {
            $this->notificationService->sendWhatsAppOrderConfirmation($order);
        }

        if ($method === 'sms' || $method === 'both') {
            $this->notificationService->sendSmsOrderConfirmation($order);
        }
    }

    public function cancelOrder(Order $order, ?string $reason, int|string $actorId, bool $sendNotification = true): Order
    {
        $oldStatus = $order->order_status;

        $cancelled = DB::transaction(function () use ($order, $reason, $actorId, &$oldStatus) {
            $locked = Order::where('id', $order->id)->with(['items', 'latestPayment'])->lockForUpdate()->firstOrFail();
            $oldStatus = $locked->order_status;

            if (!$locked->canUpdateStatus(Order::STATUS_CANCELLED)) {
                throw new \RuntimeException("Order #{$locked->id} cannot be cancelled from status {$oldStatus}.");
            }

            foreach ($locked->items as $item) {
                $product = Product::where('id', $item->product_id)->lockForUpdate()->first();
                if ($product) {
                    $prevQty = (int) $product->quantity;
                    $product->quantity = $prevQty + $item->quantity;
                    $product->sales_count = max(0, (int) $product->sales_count - $item->quantity);
                    $product->save();

                    StockMovement::create([
                        'product_id' => $product->id,
                        'quantity' => $item->quantity,
                        'type' => 'in',
                        'reference_type' => 'order_cancellation',
                        'reference_id' => $locked->id,
                        'notes' => "Order #{$locked->id} cancelled - stock restored" . ($item->variant_name ? " ({$item->variant_name})" : ''),
                        'previous_quantity' => $prevQty,
                        'new_quantity' => $product->quantity,
                        'performed_by' => is_numeric($actorId) ? (int) $actorId : null,
                    ]);
                }

                if ($item->variant_id) {
                    $variant = ProductVariant::where('id', $item->variant_id)->lockForUpdate()->first();
                    if ($variant) {
                        $variant->stock_quantity = (int) $variant->stock_quantity + $item->quantity;
                        $variant->save();
                    }
                }
            }

            if ($locked->payment_status === 'paid' && $locked->latestPayment) {
                app(PaymentService::class)->updateRefund(
                    $locked->latestPayment,
                    'refund_pending',
                    null,
                    'Order cancelled: ' . ($reason ?: 'Cancelled before completion')
                );
            } else {
                Payment::where('order_id', $locked->id)
                    ->whereIn('status', [Payment::STATUS_PENDING, Payment::STATUS_PROCESSING])
                    ->update(['status' => Payment::STATUS_CANCELLED]);

                $locked->payment_status = 'unpaid';
            }

            $locked->order_status = Order::STATUS_CANCELLED;
            $locked->cancelled_at = now();
            $locked->cancellation_reason = $reason ?: 'Order cancelled';
            $locked->save();

            $locked->statusHistories()->create([
                'old_status' => $oldStatus,
                'new_status' => Order::STATUS_CANCELLED,
                'notes' => $reason ?: 'Order cancelled',
                'changed_by' => (string) $actorId,
                'changed_at' => now(),
            ]);

            return $locked;
        });

        Cache::forget('admin_dashboard_stats');

        if ($sendNotification) {
            try {
                event(new OrderStatusChanged($cancelled, $oldStatus, Order::STATUS_CANCELLED));
            } catch (\Exception $e) {
                Log::warning('Order cancellation event dispatch failed: ' . $e->getMessage());
            }
        }

        return $cancelled;
    }

    public function generateTrackingId(): string
    {
        return 'TGN-' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));
    }
}
