<?php

namespace App\Services\Report\Concerns;

use App\Models\Payment;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Shift;
use App\Models\StockMovement;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;

trait BuildsReportSummaries
{
    public function summaryNumbers(string $key, array $filters, User $user): array
    {
        $filters = $this->filters($filters);
        $from = CarbonImmutable::parse($filters['from'])->startOfDay();
        $to = CarbonImmutable::parse($filters['to'])->endOfDay();

        return match ($key) {
            'sales_by_cashier' => $this->salesSummary($this->salesQuery($from, $to, $user), 'cashiers'),
            'sales_by_date' => $this->salesSummary($this->salesQuery($from, $to, $user), 'days'),
            'sales_by_item' => $this->itemSummary($from, $to, $user),
            'stock_movements' => $this->movementSummary($from, $to),
            'transactions' => $this->transactionSummary($from, $to, $user),
            'shifts' => $this->shiftSummary($from, $to, $user),
        };
    }

    private function salesSummary(Builder $sales, string $groupLabel): array
    {
        $totals = (clone $sales)
            ->selectRaw(
                'COUNT(*) as transactions, '
                .'COALESCE(SUM(total_cents), 0) as total_cents, '
                .'COALESCE(SUM(tax_total_cents), 0) as tax_cents',
            )
            ->first();
        $groups = $groupLabel === 'cashiers'
            ? (clone $sales)->distinct()->count('sales.user_id')
            : (int) ((clone $sales)
                ->selectRaw('COUNT(DISTINCT DATE(sales.created_at)) as group_count')
                ->first()
                ->group_count ?? 0);

        return [
            $this->summaryNumber('Sales total', (int) $totals->total_cents, 'money'),
            $this->summaryNumber('Completed transactions', (int) $totals->transactions),
            $this->summaryNumber($groupLabel === 'cashiers' ? 'Cashiers' : 'Sales days', (int) $groups),
            $this->summaryNumber('Tax collected', (int) $totals->tax_cents, 'money'),
        ];
    }

    private function itemSummary(CarbonImmutable $from, CarbonImmutable $to, User $user): array
    {
        $totals = SaleItem::query()->forCompletedSalesBetween($from, $to, $user)
            ->selectRaw(
                'COUNT(DISTINCT sales.id) as transactions, '
                .'COUNT(DISTINCT sale_items.name) as items, '
                .'COALESCE(SUM(sale_items.quantity), 0) as quantity, '
                .'COALESCE(SUM(sale_items.discount_cents), 0) as discount_cents, '
                .'COALESCE(SUM(sale_items.tax_cents), 0) as tax_cents, '
                .'COALESCE(SUM(sale_items.line_total_cents), 0) as total_cents',
            )
            ->first();

        return [
            $this->summaryNumber('Net sales', (int) $totals->total_cents, 'money'),
            $this->summaryNumber('Units sold', (float) $totals->quantity, 'quantity'),
            $this->summaryNumber('Items', (int) $totals->items),
            $this->summaryNumber('Transactions', (int) $totals->transactions),
            $this->summaryNumber('Discounts', (int) $totals->discount_cents, 'money'),
            $this->summaryNumber('Tax', (int) $totals->tax_cents, 'money'),
        ];
    }

    private function movementSummary(CarbonImmutable $from, CarbonImmutable $to): array
    {
        $totals = StockMovement::query()->createdBetween($from, $to)
            ->selectRaw(
                'COUNT(*) as movements, '
                .'COUNT(DISTINCT product_id) as products, '
                .'COALESCE(SUM(quantity), 0) as quantity',
            )
            ->first();

        return [
            $this->summaryNumber('Movement records', (int) $totals->movements),
            $this->summaryNumber('Products affected', (int) $totals->products),
            $this->summaryNumber('Units moved', (float) $totals->quantity, 'quantity'),
        ];
    }

    private function transactionSummary(CarbonImmutable $from, CarbonImmutable $to, User $user): array
    {
        $payments = Payment::query()->forCompletedSalesBetween($from, $to, $user);
        $totals = (clone $payments)
            ->selectRaw(
                'COUNT(DISTINCT sales.id) as transactions, '
                .'COUNT(payments.id) as payment_lines, '
                .'COALESCE(SUM(payments.amount_cents), 0) as total_cents',
            )
            ->first();
        $methods = (clone $payments)->select('payments.method_type', 'payments.method_name')
            ->groupBy('payments.method_type', 'payments.method_name')->get()->count();

        return [
            $this->summaryNumber('Collected', (int) $totals->total_cents, 'money'),
            $this->summaryNumber('Transactions', (int) $totals->transactions),
            $this->summaryNumber('Payment lines', (int) $totals->payment_lines),
            $this->summaryNumber('Payment methods', (int) $methods),
        ];
    }

    private function shiftSummary(CarbonImmutable $from, CarbonImmutable $to, User $user): array
    {
        $shifts = Shift::query()->visibleTo($user)->openedBetween($from, $to);
        $shiftCount = (clone $shifts)->count();
        $sales = Sale::query()->where('status', Sale::STATUS_COMPLETED)
            ->whereIn('shift_id', (clone $shifts)->select('id'));
        $salesTotals = (clone $sales)
            ->selectRaw('COUNT(*) as transactions, COALESCE(SUM(total_cents), 0) as total_cents')
            ->first();
        $variance = (clone $shifts)->whereNotNull('variance')->sum('variance');

        return [
            $this->summaryNumber('Shifts', (int) $shiftCount),
            $this->summaryNumber('Completed sales', (int) $salesTotals->transactions),
            $this->summaryNumber('Sales total', (int) $salesTotals->total_cents, 'money'),
            $this->summaryNumber('Net cash variance', (int) $variance, 'money'),
        ];
    }

    private function summaryNumber(string $label, int|float $value, string $format = 'number'): array
    {
        return ['label' => $label, 'value' => $value, 'format' => $format];
    }
}
