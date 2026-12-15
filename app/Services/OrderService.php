<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use App\Events\OrderCreated;
use App\Models\Product;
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
            $total = 0;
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
                    $unitPrice = $product->effective_price;
                }

                $lockedProducts[$item->product_id] = $product;
                $total += $unitPrice * $item->quantity;
            }

            // Create order
            $order = Order::create([
                'user_id' => $userId,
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
                'total_amount' => $total,
                'notification_method' => $orderData['notification_method'] ?? 'email',
                'notes' => $orderData['notes'] ?? null,
            ]);

            // Create order items & update stock atomically
            foreach ($cartItems as $item) {
                $product = $lockedProducts[$item->product_id];
                $variant = $lockedVariants[$item->id] ?? null;
                $unitPrice = $variant ? (float) $variant->price : $product->effective_price;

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

    public function generateTrackingId(): string
    {
        return 'TGN-' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));
    }
}
