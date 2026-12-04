<?php

namespace App\Services\Dashboard;

use App\Models\Sale;
use App\Models\Shift;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function pageData(User $user): array
    {
        $canViewSales = $user->can('sales.view') || $user->can('sales.view-all');
        $canViewAllSales = $user->can('sales.view-all');
        $start = CarbonImmutable::today()->startOfDay();
        $end = CarbonImmutable::today()->endOfDay();
        $sales = Sale::query()->completedBetween($start, $end, $user);

        $totals = $canViewSales
            ? (clone $sales)->selectRaw('COUNT(*) as count, COALESCE(SUM(total_cents), 0) as total_cents')->first()
            : (object) ['count' => 0, 'total_cents' => 0];

        $salesByHour = $canViewSales ? $this->salesByHour($sales) : [];
        $recentSales = $canViewSales
            ? (clone $sales)->with('user:id,name')->latest('created_at')->latest('id')->limit(6)->get()
                ->map(fn (Sale $sale): array => [
                    'id' => $sale->id,
                    'receipt_no' => $sale->receipt_no,
                    'cashier' => $canViewAllSales ? $sale->user?->name : null,
                    'total_cents' => (int) $sale->total_cents,
                    'created_at' => $sale->created_at?->toIso8601String(),
                ])->all()
            : [];

        return [
            'sales' => [
                'canView' => $canViewSales,
                'total_cents' => (int) $totals->total_cents,
                'count' => (int) $totals->count,
                'average_cents' => $totals->count ? (int) round($totals->total_cents / $totals->count) : 0,
                'byHour' => array_map(fn (int $hour): array => [
                    'hour' => $hour,
                    'label' => CarbonImmutable::today()->setHour($hour)->format('g A'),
                    'total_cents' => (int) ($salesByHour[$hour] ?? 0),
                ], range(0, 23)),
                'recent' => $recentSales,
            ],
            'activeShift' => $this->activeShift($user),
        ];
    }

    /** @return array<int, int> */
    private function salesByHour(Builder $sales): array
    {
        $hourExpression = match (DB::connection()->getDriverName()) {
            'mysql', 'mariadb' => 'HOUR(sales.created_at)',
            'pgsql' => 'EXTRACT(HOUR FROM sales.created_at)::integer',
            'sqlsrv' => 'DATEPART(hour, sales.created_at)',
            default => "CAST(strftime('%H', sales.created_at) AS INTEGER)",
        };

        return (clone $sales)
            ->selectRaw("{$hourExpression} as sale_hour, COALESCE(SUM(sales.total_cents), 0) as total_cents")
            ->groupByRaw($hourExpression)
            ->pluck('total_cents', 'sale_hour')
            ->mapWithKeys(fn ($total, $hour): array => [(int) $hour => (int) $total])
            ->all();
    }

    private function activeShift(User $user): array
    {
        $canViewAll = $user->can('shifts.view-all');
        $canViewOwn = $canViewAll || $user->can('shifts.manage') || $user->can('shifts.cash-movement');

        if (! $canViewOwn) {
            return ['canView' => false, 'canViewAll' => false, 'count' => 0, 'openedAt' => null];
        }

        $shifts = Shift::query()->open()
            ->when(! $canViewAll, fn (Builder $query) => $query->where('user_id', $user->id));
        $count = (clone $shifts)->count();
        $current = $canViewAll ? null : $shifts->latest('opened_at')->first(['opened_at']);

        return [
            'canView' => true,
            'canViewAll' => $canViewAll,
            'count' => $count,
            'openedAt' => $current?->opened_at?->toIso8601String(),
        ];
    }
}
