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
use Illuminate\Support\Facades\DB;

trait BuildsPrintableReports
{
    public function printableReport(string $key, array $filters, User $user): array
    {
        $filters = $this->filters($filters);
        $from = CarbonImmutable::parse($filters['from'])->startOfDay();
        $to = CarbonImmutable::parse($filters['to'])->endOfDay();
        $sales = fn () => $this->salesQuery($from, $to, $user);

        [$title, $columns, $rows] = match ($key) {
            'sales_by_cashier' => ['Sales by cashier', [
                ['key' => 'cashier', 'label' => 'Cashier'],
                ['key' => 'sales_count', 'label' => 'Transactions'],
                ['key' => 'total_cents', 'label' => 'Sales total', 'type' => 'money'],
                ['key' => 'tax_cents', 'label' => 'Tax collected', 'type' => 'money'],
            ], $this->printSalesByCashier($sales())],
            'sales_by_date' => ['Sales by date', [
                ['key' => 'date', 'label' => 'Date', 'type' => 'date'],
                ['key' => 'sales_count', 'label' => 'Transactions'],
                ['key' => 'total_cents', 'label' => 'Sales total', 'type' => 'money'],
                ['key' => 'tax_cents', 'label' => 'Tax collected', 'type' => 'money'],
            ], $this->printSalesByDate($sales())],
            'sales_by_item' => ['Sales by item', [
                ['key' => 'item', 'label' => 'Item'],
                ['key' => 'quantity', 'label' => 'Quantity sold', 'type' => 'quantity'],
                ['key' => 'transaction_count', 'label' => 'Transactions'],
                ['key' => 'discount_cents', 'label' => 'Discounts', 'type' => 'money'],
                ['key' => 'tax_cents', 'label' => 'Tax', 'type' => 'money'],
                ['key' => 'total_cents', 'label' => 'Sales total', 'type' => 'money'],
            ], $this->printSalesByItem($from, $to, $user)],
            'stock_movements' => ['Inventory movements', [
                ['key' => 'date', 'label' => 'Date / time', 'type' => 'datetime'],
                ['key' => 'product', 'label' => 'Product', 'secondary' => 'reference'],
                ['key' => 'type', 'label' => 'Movement', 'type' => 'humanize'],
                ['key' => 'quantity', 'label' => 'Quantity', 'type' => 'quantity'],
                ['key' => 'user', 'label' => 'Recorded by', 'secondary' => 'note'],
            ], $this->printStockMovements($from, $to)],
            'transactions' => ['Transactions by payment', [
                ['key' => 'method', 'label' => 'Payment method', 'secondary' => 'type'],
                ['key' => 'transaction_count', 'label' => 'Transactions'],
                ['key' => 'payment_count', 'label' => 'Payment lines'],
                ['key' => 'total_cents', 'label' => 'Collected', 'type' => 'money'],
            ], $this->printTransactions($from, $to, $user)],
            'shifts' => ['Shift reconciliation', [
                ['key' => 'cashier', 'label' => 'Cashier'],
                ['key' => 'status', 'label' => 'Status', 'type' => 'humanize'],
                ['key' => 'opened_at', 'label' => 'Opened', 'type' => 'datetime'],
                ['key' => 'closed_at', 'label' => 'Closed', 'type' => 'datetime'],
                ['key' => 'sales_count', 'label' => 'Sales'],
                ['key' => 'sales_total_cents', 'label' => 'Sales total', 'type' => 'money'],
                ['key' => 'opening_float_cents', 'label' => 'Opening float', 'type' => 'money'],
                ['key' => 'expected_cash_cents', 'label' => 'Expected cash', 'type' => 'money'],
                ['key' => 'counted_cash_cents', 'label' => 'Counted cash', 'type' => 'money'],
                ['key' => 'variance_cents', 'label' => 'Variance', 'type' => 'money'],
                ['key' => 'cash_in_cents', 'label' => 'Cash in', 'type' => 'money'],
                ['key' => 'cash_out_cents', 'label' => 'Cash out', 'type' => 'money'],
            ], $this->printShifts($from, $to, $user)],
        };

        return [
            'title' => $title,
            'summary' => $this->summaryNumbers($key, $filters, $user),
            'columns' => $columns,
            'rows' => $rows,
            'from' => $filters['from'],
            'to' => $filters['to'],
        ];
    }

    private function printSalesByCashier(Builder $sales): array
    {
        return (clone $sales)->join('users', 'users.id', '=', 'sales.user_id')
            ->select('sales.user_id', 'users.name as cashier')
            ->selectRaw(
                'COUNT(sales.id) as sales_count, '
                .'SUM(sales.total_cents) as total_cents, '
                .'SUM(sales.tax_total_cents) as tax_cents',
            )
            ->groupBy('sales.user_id', 'users.name')->orderByDesc('total_cents')->orderBy('users.name')
            ->get()->map(fn (object $row): array => [
                'cashier' => $row->cashier,
                'sales_count' => (int) $row->sales_count,
                'total_cents' => (int) $row->total_cents,
                'tax_cents' => (int) $row->tax_cents,
            ])->all();
    }

    private function printSalesByDate(Builder $sales): array
    {
        return (clone $sales)->selectRaw(
            'DATE(sales.created_at) as report_date, '
            .'COUNT(sales.id) as sales_count, '
            .'SUM(sales.total_cents) as total_cents, '
            .'SUM(sales.tax_total_cents) as tax_cents',
        )
            ->groupBy(DB::raw('DATE(sales.created_at)'))->orderByDesc('report_date')
            ->get()->map(fn (object $row): array => [
                'date' => $row->report_date,
                'sales_count' => (int) $row->sales_count,
                'total_cents' => (int) $row->total_cents,
                'tax_cents' => (int) $row->tax_cents,
            ])->all();
    }

    private function printSalesByItem(CarbonImmutable $from, CarbonImmutable $to, User $user): array
    {
        return SaleItem::query()->forCompletedSalesBetween($from, $to, $user)
            ->select('sale_items.name as item_name')
            ->selectRaw(
                'COUNT(DISTINCT sales.id) as transaction_count, '
                .'SUM(sale_items.quantity) as quantity, '
                .'SUM(sale_items.discount_cents) as discount_cents, '
                .'SUM(sale_items.tax_cents) as tax_cents, '
                .'SUM(sale_items.line_total_cents) as total_cents',
            )
            ->groupBy('sale_items.name')->orderByDesc('total_cents')->orderBy('sale_items.name')
            ->get()->map(fn (object $row): array => [
                'item' => $row->item_name,
                'transaction_count' => (int) $row->transaction_count,
                'quantity' => (float) $row->quantity,
                'discount_cents' => (int) $row->discount_cents,
                'tax_cents' => (int) $row->tax_cents,
                'total_cents' => (int) $row->total_cents,
            ])->all();
    }

    private function printStockMovements(CarbonImmutable $from, CarbonImmutable $to): array
    {
        return StockMovement::query()->createdBetween($from, $to)->with(['product:id,name', 'user:id,name', 'sale:id,receipt_no'])
            ->latest('created_at')->latest('id')
            ->get()->map(fn (StockMovement $movement): array => [
                'date' => $movement->created_at?->toIso8601String(),
                'product' => $movement->product?->name ?? 'Deleted product',
                'type' => $movement->type,
                'quantity' => (float) $movement->quantity,
                'user' => $movement->user?->name ?? 'Unknown user',
                'reference' => $movement->sale?->receipt_no,
                'note' => $movement->note,
            ])->all();
    }

    private function printTransactions(CarbonImmutable $from, CarbonImmutable $to, User $user): array
    {
        return Payment::query()->forCompletedSalesBetween($from, $to, $user)
            ->select('payments.method_name', 'payments.method_type')
            ->selectRaw(
                'COUNT(DISTINCT sales.id) as transaction_count, '
                .'COUNT(payments.id) as payment_count, '
                .'SUM(payments.amount_cents) as total_cents',
            )
            ->groupBy('payments.method_name', 'payments.method_type')
            ->orderByDesc('total_cents')
            ->orderBy('payments.method_name')
            ->get()->map(fn (object $row): array => [
                'method' => $row->method_name,
                'type' => $row->method_type,
                'transaction_count' => (int) $row->transaction_count,
                'payment_count' => (int) $row->payment_count,
                'total_cents' => (int) $row->total_cents,
            ])->all();
    }

    private function printShifts(CarbonImmutable $from, CarbonImmutable $to, User $user): array
    {
        return Shift::query()->visibleTo($user)->openedBetween($from, $to)->with('user:id,name')
            ->withCount([
                'sales as completed_sales_count' => fn (Builder $query) => $query
                    ->where('status', Sale::STATUS_COMPLETED),
            ])
            ->withSum([
                'sales as completed_sales_total_cents' => fn (Builder $query) => $query
                    ->where('status', Sale::STATUS_COMPLETED),
            ], 'total_cents')
            ->withSum([
                'cashMovements as cash_in_cents' => fn (Builder $query) => $query
                    ->where('type', 'cash_in'),
            ], 'amount_cents')
            ->withSum([
                'cashMovements as cash_out_cents' => fn (Builder $query) => $query
                    ->where('type', 'cash_out'),
            ], 'amount_cents')
            ->latest('opened_at')->latest('id')->get()
            ->map(fn (Shift $shift): array => [
                'cashier' => $shift->user?->name ?? 'Unknown user',
                'status' => $shift->status,
                'opened_at' => $shift->opened_at?->toIso8601String(),
                'closed_at' => $shift->closed_at?->toIso8601String(),
                'sales_count' => (int) $shift->completed_sales_count,
                'sales_total_cents' => (int) ($shift->completed_sales_total_cents ?? 0),
                'opening_float_cents' => (int) $shift->opening_float,
                'expected_cash_cents' => (int) $shift->expected_cash,
                'counted_cash_cents' => $shift->counted_cash === null ? null : (int) $shift->counted_cash,
                'variance_cents' => $shift->variance === null ? null : (int) $shift->variance,
                'cash_in_cents' => (int) ($shift->cash_in_cents ?? 0),
                'cash_out_cents' => (int) ($shift->cash_out_cents ?? 0),
            ])->all();
    }
}
