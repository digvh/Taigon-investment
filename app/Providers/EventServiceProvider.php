<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     */
    protected $listen = [
        \App\Events\OrderCreated::class => [
            \App\Listeners\SendOrderConfirmation::class,
        ],
        \App\Events\OrderStatusChanged::class => [
            \App\Listeners\SendOrderStatusNotification::class,
        ],
        \App\Events\UserRegistered::class => [
            \App\Listeners\SendWelcomeEmail::class,
        ],
        \App\Events\LowStockAlert::class => [
            \App\Listeners\SendLowStockAlert::class,
        ],
        \App\Events\StockUpdated::class => [
            \App\Listeners\LogStockMovement::class,
        ],
    ];
}
