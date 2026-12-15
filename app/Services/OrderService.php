<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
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
            // Validate stock and lock product rows before creating order items
            $lockedProducts = [];
            $total = 0;
            foreach ($cartItems as $item) {
                $product = Product::where('id', $item->product_id)->lockForUpdate()->firstOrFail();
                if ($product->quantity < $item->quantity) {
                    throw new \RuntimeException("Insufficient stock for {$product->name}. Available: {$product->quantity}");
                }
                $lockedProducts[$item->product_id] = $product;
                $total += $product->price * $item->quantity;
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

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item->quantity,
                    'price' => $product->price,
                ]);

                $oldQty = $product->quantity;
                $product->quantity -= $item->quantity;
                $product->save();

                StockMovement::create([
                    'product_id' => $product->id,
                    'quantity' => $item->quantity,
                    'type' => 'out',
                    'reference_type' => 'order',
                    'reference_id' => $order->id,
                    'notes' => "Order #{$order->id} - {$product->name}",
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
