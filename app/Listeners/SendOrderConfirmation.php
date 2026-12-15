<?php

namespace App\Listeners;

use App\Events\OrderCreated;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Log;

class SendOrderConfirmation
{
    public function handle(OrderCreated $event): void
    {
        try {
            app(NotificationService::class)->sendOrderConfirmation($event->order);
            Log::info('Order confirmation notification processed', ['order_id' => $event->order->id]);
        } catch (\Exception $e) {
            Log::error('Failed to process order confirmation notification', [
                'order_id' => $event->order->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
