<?php

namespace App\Services\Shift;

use App\Models\Reason;
use App\Models\Shift;
use App\Models\User;

class ShiftOverviewService
{
    public function pageData(User $user): array
    {
        $canViewAll = $user->can('shifts.view-all');

        return [
            'shift' => Shift::query()->openForUser($user)
                ->with(['cashMovements' => fn ($query) => $query->latest()->limit(20)])
                ->latest('opened_at')->first(),
            'shifts' => Shift::query()->visibleTo($user)
                ->with('user:id,name')
                ->withCompletedSalesCount()
                ->latest('opened_at')->paginate(20)->withQueryString()
                ->through(fn (Shift $shift): array => [
                    'id' => $shift->id,
                    'cashier' => $shift->user?->name,
                    'status' => $shift->status,
                    'opening_float' => $shift->opening_float,
                    'expected_cash' => $shift->expected_cash,
                    'counted_cash' => $shift->counted_cash,
                    'variance' => $shift->variance,
                    'completed_sales_count' => $shift->completed_sales_count,
                    'opened_at' => $shift->opened_at?->toIso8601String(),
                    'closed_at' => $shift->closed_at?->toIso8601String(),
                ]),
            'reasons' => Reason::query()->activeOfTypes(['cash_in', 'cash_out'])->get(['id', 'type', 'name']),
            'canViewAll' => $canViewAll,
            'canApproveVariance' => $user->can('shifts.approve-variance'),
            'varianceLimitCents' => (int) config('pos.shift_variance_limit_cents', 10000),
        ];
    }
}
