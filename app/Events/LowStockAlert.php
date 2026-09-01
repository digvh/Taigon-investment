<?php

namespace App\Events;

use App\Models\Product;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LowStockAlert
{
    use Dispatchable, SerializesModels;

    public Product $product;
    public int $currentQuantity;

    public function __construct(Product $product, int $currentQuantity)
    {
        $this->product = $product;
        $this->currentQuantity = $currentQuantity;
    }
}
