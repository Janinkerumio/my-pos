<?php

namespace App\Services\Inventory;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryService
{
    public function pageData(string $search, User $user): array
    {
        return [
            'products' => Product::query()->trackedInventory($search)
                ->paginate(15)->withQueryString()->through(fn (Product $product): array => [
                    'id' => $product->id, 'name' => $product->name, 'barcode' => $product->barcode,
                    'stock' => (float) $product->stock, 'unit' => $product->unit?->abbreviation ?? $product->unit?->name,
                ]),
            'movements' => StockMovement::query()->inventoryHistory()
                ->paginate(15, ['*'], 'movement_page')->withQueryString()->through(fn (StockMovement $movement): array => [
                    'id' => $movement->id, 'product' => $movement->product?->name, 'user' => $movement->user?->name,
                    'type' => $movement->type, 'quantity' => (float) $movement->quantity, 'note' => $movement->note,
                    'created_at' => $movement->created_at?->toIso8601String(),
                ]),
            'search' => $search,
            'canAdjust' => $user->can('inventory.adjust'),
        ];
    }

    public function adjustmentOptions(): array
    {
        return Product::query()->trackedInventory()
            ->get(['id', 'unit_id', 'name', 'stock'])
            ->map(fn (Product $product): array => [
                'id' => $product->id,
                'name' => $product->name,
                'stock' => (float) $product->stock,
                'unit' => $product->unit?->abbreviation ?? $product->unit?->name,
            ])
            ->all();
    }

    public function adjust(array $data, User $actor): StockMovement
    {
        return DB::transaction(function () use ($data, $actor): StockMovement {
            $product = Product::query()->whereKey($data['product_id'])->where('is_active', true)
                ->where('track_stock', true)->lockForUpdate()->first();

            if (! $product) {
                throw ValidationException::withMessages(['product_id' => 'Choose an active stock-tracked product.']);
            }

            $quantity = (float) $data['quantity'];
            if ($data['direction'] === 'out' && $quantity > (float) $product->stock) {
                throw ValidationException::withMessages(['quantity' => 'Stock cannot be reduced below zero.']);
            }

            $product->increment('stock', $data['direction'] === 'in' ? $quantity : -$quantity);

            return StockMovement::create([
                'product_id' => $product->id,
                'user_id' => $actor->id,
                'type' => $data['direction'] === 'in' ? 'adjustment_in' : 'adjustment_out',
                'quantity' => $quantity,
                'note' => $data['reason'],
            ]);
        }, attempts: 3);
    }
}
