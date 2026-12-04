<?php

namespace App\Services\Shift;

use App\Models\CashMovement;
use App\Models\Reason;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ShiftCashControlService
{
    public function current(User $user): ?Shift
    {
        return Shift::query()->with(['cashMovements:id,shift_id,user_id,type,amount_cents,reason,created_at'])
            ->where('user_id', $user->id)
            ->where('status', Shift::STATUS_OPEN)
            ->latest('opened_at')
            ->first();
    }

    public function recordMovement(User $user, array $data): CashMovement
    {
        return DB::transaction(function () use ($user, $data): CashMovement {
            $shift = Shift::query()->where('user_id', $user->id)->where('status', Shift::STATUS_OPEN)->lockForUpdate()->first();
            if (! $shift) {
                throw ValidationException::withMessages(['shift' => 'Open a shift before recording a cash movement.']);
            }

            if (! empty($data['reason_id'])) {
                $reason = Reason::query()->whereKey($data['reason_id'])->where('is_active', true)->where('type', $data['type'])->first();
                if (! $reason) {
                    throw ValidationException::withMessages(['reason_id' => 'Choose an active reason for this cash movement.']);
                }
            }

            if ($data['type'] === 'cash_out' && $data['amount_cents'] > $shift->expected_cash) {
                throw ValidationException::withMessages(['amount_cents' => 'Cash out cannot exceed the expected drawer balance.']);
            }

            $movement = $shift->cashMovements()->create([
                'user_id' => $user->id,
                ...$data,
            ]);
            $shift->adjustExpectedCash($data['type'] === 'cash_in' ? $data['amount_cents'] : -$data['amount_cents']);

            return $movement;
        }, attempts: 3);
    }

    public function close(User $user, array $data): Shift
    {
        return DB::transaction(function () use ($user, $data): Shift {
            $shift = Shift::query()->where('user_id', $user->id)->where('status', Shift::STATUS_OPEN)->lockForUpdate()->first();
            if (! $shift) {
                throw ValidationException::withMessages(['shift' => 'There is no open shift to close.']);
            }
            if ($shift->sales()->where('status', 'draft')->exists()) {
                throw ValidationException::withMessages(['shift' => 'Resume or finish held tickets before closing the shift.']);
            }

            $variance = $data['counted_cash_cents'] - $shift->expected_cash;
            $limit = max(0, (int) config('pos.shift_variance_limit_cents', 10000));
            $approver = abs($variance) > $limit ? $this->authorizeVariance($data['manager_pin'] ?? null) : null;

            $shift->update([
                'counted_cash' => $data['counted_cash_cents'],
                'variance' => $variance,
                'variance_approved_by' => $approver?->id,
                'variance_approved_at' => $approver ? now() : null,
                'status' => Shift::STATUS_CLOSED,
                'closed_at' => now(),
            ]);

            return $shift->fresh();
        }, attempts: 3);
    }

    private function authorizeVariance(?string $pin): User
    {
        if (! $pin) {
            throw ValidationException::withMessages(['manager_pin' => 'A manager PIN is required for this variance.']);
        }

        $approver = User::query()->where('is_active', true)->whereNotNull('pin')->get()->first(
            fn (User $user): bool => $user->can('shifts.approve-variance') && Hash::check($pin, $user->pin),
        );

        if (! $approver) {
            throw ValidationException::withMessages(['manager_pin' => 'The PIN does not belong to a user allowed to approve shift variances.']);
        }

        return $approver;
    }
}
