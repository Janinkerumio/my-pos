<?php

namespace App\Services\Shift;

use App\Models\Shift;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ShiftOpeningService
{
    public function open(User $user, int $openingFloatCents): Shift
    {
        return DB::transaction(function () use ($user, $openingFloatCents): Shift {
            $user->newQuery()->lockForUpdate()->findOrFail($user->id);

            if (Shift::query()->where('user_id', $user->id)->where('status', Shift::STATUS_OPEN)->exists()) {
                throw ValidationException::withMessages(['shift' => 'You already have an open shift.']);
            }

            return Shift::create([
                'user_id' => $user->id,
                'status' => Shift::STATUS_OPEN,
                'opening_float' => $openingFloatCents,
                'expected_cash' => $openingFloatCents,
                'opened_at' => now(),
            ]);
        }, attempts: 3);
    }
}
