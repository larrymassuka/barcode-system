<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class StockService
{
    public function move(Product $product, int $quantity, string $type, array $extra = []): StockMovement
    {
        if ($quantity === 0) {
            throw new InvalidArgumentException('Quantity cannot be zero.');
        }

        return DB::transaction(function () use ($product, $quantity, $type, $extra) {
            $fresh = Product::lockForUpdate()->find($product->id);
            $newStock = $fresh->stock_quantity + $quantity;

            if ($newStock < 0) {
                throw new InvalidArgumentException('Insufficient stock.');
            }

            $fresh->update(['stock_quantity' => $newStock]);

            return $fresh->movements()->create([
                'user_id'     => auth()->id(),
                'type'        => $type,
                'quantity'    => $quantity,
                'stock_after' => $newStock,
                'unit_price'  => $extra['unit_price'] ?? null,
                'note'        => $extra['note'] ?? null,
            ]);
        });
    }

    public function recordSale(Product $product, int $qty): StockMovement
    {
        return $this->move($product, -abs($qty), 'sale', [
            'unit_price' => $product->selling_price,
        ]);
    }

    public function recordPurchase(Product $product, int $qty, ?float $unitPrice = null): StockMovement
    {
        return $this->move($product, abs($qty), 'purchase', [
            'unit_price' => $unitPrice,
        ]);
    }
}