<?php

namespace App\Listeners;

use App\Events\OrderCreated;
use App\Jobs\SendOrderConfirmationEmail;
use Illuminate\Support\Facades\Log;

class SendOrderConfirmation
{
    public function handle(OrderCreated $event): void
    {
        try {
            SendOrderConfirmationEmail::dispatch($event->order);
            Log::info('Order confirmation job dispatched', ['order_id' => $event->order->id]);
        } catch (\Exception $e) {
            Log::error('Failed to dispatch order confirmation job', [
                'order_id' => $event->order->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
