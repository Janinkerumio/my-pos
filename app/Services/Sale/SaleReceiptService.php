<?php

namespace App\Services\Sale;

use App\Models\Sale;
use App\Models\StoreProfile;

class SaleReceiptService
{
    public function data(Sale $sale): array
    {
        $sale->loadMissing(['user:id,name', 'items', 'payments']);
        $store = StoreProfile::current();

        return [
            'sale_id' => $sale->id,
            'client_uuid' => $sale->client_uuid,
            'receipt_no' => $sale->receipt_no,
            'status' => $sale->status,
            'cashier' => $sale->user?->name,
            'created_at' => $sale->created_at?->toIso8601String(),
            'store' => [
                'name' => $store?->name ?: config('app.name'),
                'address' => $store?->address ?? '',
                'operation_started_at' => $store?->operation_started_at?->toDateString(),
            ],
            'items' => $sale->items->map(fn ($item): array => [
                'name' => $item->name,
                'quantity' => (float) $item->quantity,
                'unit_price_cents' => $item->unit_price_cents,
                'tax_cents' => $item->tax_cents,
                'discount_cents' => $item->discount_cents,
                'tax_name' => $item->tax_name,
                'line_total_cents' => $item->line_total_cents,
            ])->all(),
            'payments' => $sale->payments->map(fn ($payment): array => [
                'method' => $payment->method_name,
                'amount_cents' => $payment->amount_cents,
            ])->all(),
            'subtotal_cents' => $sale->subtotal_cents,
            'discount_total_cents' => $sale->discount_total_cents,
            'tax_total_cents' => $sale->tax_total_cents,
            'total_cents' => $sale->total_cents,
            'tendered_cents' => $sale->tendered_cents,
            'change_due_cents' => $sale->change_due_cents,
        ];
    }
}
