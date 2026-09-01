<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use App\Events\StockUpdated;
use App\Events\LowStockAlert;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class StockService
{
    public function incrementStock(Product $product, int $quantity, string $referenceType = null, string $notes = null): StockMovement
    {
        return $this->adjustStock($product, $quantity, 'in', $referenceType, $notes);
    }

    public function decrementStock(Product $product, int $quantity, string $referenceType = null, string $notes = null): StockMovement
    {
        return $this->adjustStock($product, -$quantity, 'out', $referenceType, $notes);
    }

    private function adjustStock(Product $product, int $change, string $type, ?string $referenceType, ?string $notes): StockMovement
    {
        DB::beginTransaction();
        try {
            $oldQty = $product->quantity;
            $newQty = $oldQty + $change;

            if ($newQty < 0) {
                throw new \Exception("Insufficient stock. Current: {$oldQty}, Requested: " . abs($change));
            }

            $product->quantity = $newQty;
            $product->save();

            $movement = StockMovement::create([
                'product_id' => $product->id,
                'quantity' => abs($change),
                'type' => $type,
                'reference_type' => $referenceType,
                'notes' => $notes,
                'previous_quantity' => $oldQty,
                'new_quantity' => $newQty,
                'performed_by' => auth()->id(),
            ]);

            DB::commit();

            event(new StockUpdated($product, $movement));

            if ($newQty <= $product->getLowStockThreshold()) {
                event(new LowStockAlert($product, $newQty));
            }

            return $movement;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Stock adjustment failed', ['product_id' => $product->id, 'error' => $e->getMessage()]);
            throw $e;
        }
    }
}