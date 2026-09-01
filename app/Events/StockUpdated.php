<?php

namespace App\Events;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class StockUpdated
{
    use Dispatchable, SerializesModels;

    public Product $product;
    public StockMovement $movement;

    public function __construct(Product $product, StockMovement $movement)
    {
        $this->product = $product;
        $this->movement = $movement;
    }
}
