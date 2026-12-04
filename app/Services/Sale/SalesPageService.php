<?php

namespace App\Services\Sale;

use App\Models\PaymentMethod;
use App\Models\Reason;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\User;
use Carbon\CarbonImmutable;

class SalesPageService
{
    public function listing(User $user, array $filters = []): array
    {
        $from = CarbonImmutable::parse($filters['from'] ?? now()->toDateString())->startOfDay();
        $to = CarbonImmutable::parse($filters['to'] ?? now()->toDateString())->endOfDay();

        return [
            'filters' => ['from' => $from->toDateString(), 'to' => $to->toDateString()],
            'summary' => $this->salesSummary($from, $to, $user),
            'trendingProducts' => $this->trendingProducts($from, $to, $user),
            'sales' => Sale::query()->historyVisibleTo($user)
                ->with('user:id,name')
                ->latest()->paginate(20)->withQueryString()->through(fn (Sale $sale): array => [
                    'id' => $sale->id,
                    'receipt_no' => $sale->receipt_no,
                    'cashier' => $sale->user?->name,
                    'total_cents' => $sale->total_cents,
                    'status' => $sale->status,
                    'created_at' => $sale->created_at?->toIso8601String(),
                ]),
        ];
    }

    private function salesSummary(CarbonImmutable $from, CarbonImmutable $to, User $user): array
    {
        $totals = Sale::query()->completedBetween($from, $to, $user)
            ->selectRaw(
                'COUNT(*) as count, '
                .'COALESCE(SUM(total_cents), 0) as total_cents, '
                .'COALESCE(SUM(tax_total_cents), 0) as tax_cents',
            )
            ->first();

        return [
            'sales_count' => (int) $totals->count,
            'sales_total_cents' => (int) $totals->total_cents,
            'tax_total_cents' => (int) $totals->tax_cents,
            'average_sale_cents' => $totals->count
                ? (int) round($totals->total_cents / $totals->count)
                : 0,
        ];
    }

    private function trendingProducts(CarbonImmutable $from, CarbonImmutable $to, User $user): array
    {
        return SaleItem::query()->trendingBetween($from, $to, $user)
            ->get()
            ->map(fn (object $row, int $index): array => [
                'rank' => $index + 1,
                'name' => $row->item_name,
                'quantity' => (float) $row->quantity,
                'total_cents' => (int) $row->total_cents,
            ])
            ->all();
    }

    public function details(User $user, Sale $sale): array
    {
        abort_unless(in_array($sale->status, [Sale::STATUS_COMPLETED, Sale::STATUS_VOID], true), 404);
        abort_unless($user->can('sales.view-all') || $sale->user_id === $user->id, 403);
        $sale->load(['user:id,name', 'items', 'payments', 'refunds']);

        return [
            'canVoid' => $user->can('sales.void') && $sale->status === Sale::STATUS_COMPLETED,
            'canRefund' => $user->can('sales.refund') && $sale->status === Sale::STATUS_COMPLETED && $sale->refunds->isEmpty(),
            'canReprint' => $user->can('sales.reprint')
                && ($user->can('sales.view-all') || $sale->user_id === $user->id),
            'reasons' => Reason::query()->activeOfTypes(['void', 'refund'])->get(['id', 'type', 'name']),
            'paymentMethods' => PaymentMethod::query()->active()->orderBy('sort_order')
                ->get(['id', 'name', 'type', 'requires_reference']),
            'sale' => [
                'id' => $sale->id,
                'receipt_no' => $sale->receipt_no,
                'cashier' => $sale->user?->name,
                'status' => $sale->status,
                'void_reason' => $sale->void_reason,
                'created_at' => $sale->created_at?->toIso8601String(),
                'subtotal_cents' => $sale->subtotal_cents,
                'tax_total_cents' => $sale->tax_total_cents,
                'total_cents' => $sale->total_cents,
                'tendered_cents' => $sale->tendered_cents,
                'change_due_cents' => $sale->change_due_cents,
                'items' => $sale->items->map(fn ($item): array => [
                    'name' => $item->name,
                    'quantity' => (float) $item->quantity,
                    'unit_price_cents' => $item->unit_price_cents,
                    'tax_cents' => $item->tax_cents,
                    'line_total_cents' => $item->line_total_cents,
                ]),
                'payments' => $sale->payments->map(fn ($payment): array => [
                    'method' => $payment->method_name,
                    'amount_cents' => $payment->amount_cents,
                ]),
                'refunds' => $sale->refunds->map(fn ($refund): array => [
                    'refund_no' => $refund->refund_no,
                    'reason' => $refund->reason,
                    'method' => $refund->method_name,
                    'amount_cents' => $refund->amount_cents,
                    'created_at' => $refund->created_at?->toIso8601String(),
                ]),
            ],
        ];
    }
}
