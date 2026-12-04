<?php

namespace App\Services\Sale;

use App\Models\Sale;
use App\Models\Shift;
use App\Models\User;

class HeldSaleService
{
    public function tickets(User $cashier): array
    {
        $shift = Shift::query()->where('user_id', $cashier->id)->where('status', Shift::STATUS_OPEN)->first();

        if (! $shift) {
            return [];
        }

        return Sale::query()->with('items:id,sale_id,product_id,name,unit_name,unit_price_cents,quantity,tax_rate_bps,tax_is_inclusive')
            ->where('shift_id', $shift->id)->where('status', Sale::STATUS_DRAFT)->latest()->get()
            ->map(fn (Sale $sale): array => [
                'id' => $sale->id,
                'client_uuid' => $sale->client_uuid,
                'total_cents' => $sale->total_cents,
                'created_at' => $sale->created_at?->toIso8601String(),
                'items' => $sale->items->map(fn ($item): array => [
                    'id' => $item->product_id,
                    'name' => $item->name,
                    'unit' => $item->unit_name ?? 'unit',
                    'price_cents' => $item->unit_price_cents,
                    'quantity' => (float) $item->quantity,
                    'tax_rate_bps' => $item->tax_rate_bps,
                    'tax_is_inclusive' => (bool) $item->tax_is_inclusive,
                ])->values(),
            ])->values()->all();
    }
}
