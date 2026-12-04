<?php

namespace App\Services\Sale;

use App\Models\Sale;
use App\Models\StockMovement;
use App\Models\User;

trait SaleStock
{
    private static function deductStock(array $lines, Sale $sale, User $cashier): void
    {
        foreach ($lines as $line) {
            $product = $line['product'];

            if (! $product->track_stock) {
                continue;
            }

            $quantity = $line['quantity'];
            $product->decrement('stock', $quantity);
            StockMovement::create([
                'product_id' => $product->id,
                'sale_id' => $sale->id,
                'user_id' => $cashier->id,
                'type' => 'sale',
                'quantity' => $quantity,
                'note' => 'Checkout '.$sale->client_uuid,
            ]);
        }
    }
}
