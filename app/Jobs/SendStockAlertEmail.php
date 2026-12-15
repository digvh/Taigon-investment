<?php

namespace App\Jobs;

use App\Models\Product;
use App\Models\User;
use App\Mail\StockAlert;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendStockAlertEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public Product $product;
    public int $currentQuantity;

    public function __construct(Product $product, int $currentQuantity)
    {
        $this->product = $product;
        $this->currentQuantity = $currentQuantity;
    }

    public function handle(): void
    {
        $admins = User::where('role', 'admin')->whereNotNull('email')->get();
        foreach ($admins as $admin) {
            Mail::to($admin->email)->send(
                new StockAlert($this->product, $this->currentQuantity)
            );
        }
    }
}