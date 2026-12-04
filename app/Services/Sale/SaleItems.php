<?php

namespace App\Services\Sale;

use App\Models\Product;
use Illuminate\Validation\ValidationException;

trait SaleItems
{
    private static function resolveItems(array $requested): array
    {
        $quantities = [];
        foreach ($requested as $entry) {
            $productId = (int) $entry['product_id'];
            $quantityMilli = (int) round((float) $entry['quantity'] * 1000, 0, PHP_ROUND_HALF_UP);
            $quantities[$productId] = ($quantities[$productId] ?? 0) + $quantityMilli;
        }

        $products = Product::query()
            ->with(['category', 'unit', 'tax'])
            ->whereIn('id', array_keys($quantities))
            ->where('is_active', true)
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        if ($products->count() !== count($quantities)) {
            throw ValidationException::withMessages(['items' => 'One or more products are unavailable. Refresh the product list and try again.']);
        }

        $lines = [];
        foreach ($quantities as $productId => $quantityMilli) {
            /** @var Product $product */
            $product = $products->get($productId);

            if ($product->track_stock && (int) round((float) $product->stock * 1000) < $quantityMilli) {
                throw ValidationException::withMessages(['items' => "{$product->name} does not have enough stock."]);
            }

            $tax = $product->tax;
            $lines[] = [
                'product' => $product,
                'product_id' => $product->id,
                'name' => $product->name,
                'barcode' => $product->barcode,
                'unit_name' => $product->unit?->name,
                'unit_price_cents' => (int) $product->price_cents,
                'quantity_milli' => $quantityMilli,
                'tax_name' => $tax?->name,
                'tax_rate_bps' => (int) ($tax?->rate_bps ?? 0),
                'tax_is_inclusive' => (bool) ($tax?->is_inclusive ?? config('pos.default_tax_inclusive')),
            ];
        }

        return $lines;
    }
}
