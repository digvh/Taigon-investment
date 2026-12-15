<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\ServiceRequest;
use App\Policies\CartPolicy;
use App\Policies\OrderPolicy;
use App\Policies\PaymentPolicy;
use App\Policies\ProductPolicy;
use App\Policies\QuotationPolicy;
use App\Policies\ServiceRequestPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Order::class => OrderPolicy::class,
        Cart::class => CartPolicy::class,
        Product::class => ProductPolicy::class,
        Payment::class => PaymentPolicy::class,
        Quotation::class => QuotationPolicy::class,
        ServiceRequest::class => ServiceRequestPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}