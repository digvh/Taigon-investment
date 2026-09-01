<?php

namespace App\Listeners;

use App\Events\LowStockAlert;
use App\Jobs\SendStockAlertEmail;
use Illuminate\Support\Facades\Log;

class SendLowStockAlert
{
    public function handle(LowStockAlert $event): void
    {
        try {
            SendStockAlertEmail::dispatch($event->product, $event->currentQuantity);
            Log::info('Low stock alert job dispatched', ['product_id' => $event->product->id]);
        } catch (\Exception $e) {
            Log::error('Failed to dispatch low stock alert job', [
                'product_id' => $event->product->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
