<?php

namespace App\Services\Report\Concerns;

use App\Models\Payment;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Shift;
use App\Models\StockMovement;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

trait BuildsPaginatedReports
{
    public function report(string $key, array $filters, User $user): LengthAwarePaginator
    {
        $filters = $this->filters($filters);
        $from = CarbonImmutable::parse($filters['from'])->startOfDay();
        $to = CarbonImmutable::parse($filters['to'])->endOfDay();

        return match ($key) {
            'sales_by_cashier' => $this->salesByCashier($this->salesQuery($from, $to, $user)),
            'sales_by_date' => $this->salesByDate($this->salesQuery($from, $to, $user)),
            'sales_by_item' => $this->salesByItem($from, $to, $user),
            'stock_movements' => $this->stockMovements($from, $to),
            'transactions' => $this->transactions($from, $to, $user),
            'shifts' => $this->shifts($from, $to, $user),
        };
    }

    private function salesQuery(CarbonImmutable $from, CarbonImmutable $to, User $user): Builder
    {
        return Sale::query()->where('sales.status', Sale::STATUS_COMPLETED)
            ->whereBetween('sales.created_at', [$from, $to])
            ->when(! $user->can('sales.view-all'), fn (Builder $query): Builder => $query->where('sales.user_id', $user->id));
    }

    private function salesByCashier(Builder $sales): LengthAwarePaginator
    {
        return (clone $sales)->join('users', 'users.id', '=', 'sales.user_id')
            ->select('sales.user_id', 'users.name as cashier')
            ->selectRaw(
                'COUNT(sales.id) as sales_count, '
                .'SUM(sales.total_cents) as total_cents, '
                .'SUM(sales.tax_total_cents) as tax_cents',
            )
            ->groupBy('sales.user_id', 'users.name')->orderByDesc('total_cents')->orderBy('users.name')
            ->paginate(20, ['*'], 'cashier_page')->withQueryString()
            ->through(fn (object $row): array => [
                'id' => (int) $row->user_id,
                'cashier' => $row->cashier,
                'sales_count' => (int) $row->sales_count,
                'total_cents' => (int) $row->total_cents,
                'tax_cents' => (int) $row->tax_cents,
            ]);
    }

    private function salesByDate(Builder $sales): LengthAwarePaginator
    {
        return (clone $sales)->selectRaw(
            'DATE(sales.created_at) as report_date, '
            .'COUNT(sales.id) as sales_count, '
            .'SUM(sales.total_cents) as total_cents, '
            .'SUM(sales.tax_total_cents) as tax_cents',
        )
            ->groupBy(DB::raw('DATE(sales.created_at)'))->orderByDesc('report_date')
            ->paginate(20, ['*'], 'date_page')->withQueryString()
            ->through(fn (object $row): array => [
                'id' => $row->report_date,
                'date' => $row->report_date,
                'sales_count' => (int) $row->sales_count,
                'total_cents' => (int) $row->total_cents,
                'tax_cents' => (int) $row->tax_cents,
            ]);
    }

    private function salesByItem(CarbonImmutable $from, CarbonImmutable $to, User $user): LengthAwarePaginator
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
            ->paginate(20, ['*'], 'item_page')->withQueryString()
            ->through(fn (object $row): array => [
                'id' => $row->item_name,
                'item' => $row->item_name,
                'transaction_count' => (int) $row->transaction_count,
                'quantity' => (float) $row->quantity,
                'discount_cents' => (int) $row->discount_cents,
                'tax_cents' => (int) $row->tax_cents,
                'total_cents' => (int) $row->total_cents,
            ]);
    }

    private function stockMovements(CarbonImmutable $from, CarbonImmutable $to): LengthAwarePaginator
    {
        return StockMovement::query()->createdBetween($from, $to)->with(['product:id,name', 'user:id,name', 'sale:id,receipt_no'])
            ->latest('created_at')->latest('id')
            ->paginate(20, ['*'], 'movement_page')->withQueryString()
            ->through(fn (StockMovement $movement): array => [
                'id' => $movement->id,
                'date' => $movement->created_at?->toIso8601String(),
                'product' => $movement->product?->name ?? 'Deleted product',
                'type' => $movement->type,
                'quantity' => (float) $movement->quantity,
                'user' => $movement->user?->name ?? 'Unknown user',
                'reference' => $movement->sale?->receipt_no,
                'note' => $movement->note,
            ]);
    }

    private function transactions(CarbonImmutable $from, CarbonImmutable $to, User $user): LengthAwarePaginator
    {
        return Payment::query()->forCompletedSalesBetween($from, $to, $user)
            ->select('payments.method_name', 'payments.method_type')
            ->selectRaw(
                'COUNT(DISTINCT sales.id) as transaction_count, '
                .'COUNT(payments.id) as payment_count, '
                .'SUM(payments.amount_cents) as total_cents',
            )
            ->groupBy('payments.method_name', 'payments.method_type')
            ->orderByDesc('total_cents')->orderBy('payments.method_name')
            ->paginate(20, ['*'], 'payment_page')->withQueryString()
            ->through(fn (object $row): array => [
                'id' => $row->method_type.'-'.$row->method_name,
                'method' => $row->method_name,
                'type' => $row->method_type,
                'transaction_count' => (int) $row->transaction_count,
                'payment_count' => (int) $row->payment_count,
                'total_cents' => (int) $row->total_cents,
            ]);
    }

    private function shifts(CarbonImmutable $from, CarbonImmutable $to, User $user): LengthAwarePaginator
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
                'cashMovements as cash_in_cents' => fn ($query) => $query
                    ->where('type', 'cash_in'),
            ], 'amount_cents')
            ->withSum([
                'cashMovements as cash_out_cents' => fn ($query) => $query
                    ->where('type', 'cash_out'),
            ], 'amount_cents')
            ->latest('opened_at')->latest('id')->paginate(20, ['*'], 'shift_page')->withQueryString()
            ->through(fn (Shift $shift): array => [
                'id' => $shift->id,
                'cashier' => $shift->user?->name ?? 'Unknown user',
                'status' => $shift->status,
                'opened_at' => $shift->opened_at?->toIso8601String(),
                'closed_at' => $shift->closed_at?->toIso8601String(),
                'opening_float_cents' => (int) $shift->opening_float,
                'expected_cash_cents' => (int) $shift->expected_cash,
                'counted_cash_cents' => $shift->counted_cash === null ? null : (int) $shift->counted_cash,
                'variance_cents' => $shift->variance === null ? null : (int) $shift->variance,
                'sales_count' => (int) $shift->completed_sales_count,
                'sales_total_cents' => (int) ($shift->completed_sales_total_cents ?? 0),
                'cash_in_cents' => (int) ($shift->cash_in_cents ?? 0),
                'cash_out_cents' => (int) ($shift->cash_out_cents ?? 0),
            ]);
    }
}
