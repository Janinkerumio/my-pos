<?php

namespace App\Services\Sale;

use App\Models\PaymentMethod;
use Illuminate\Validation\ValidationException;

trait SalePayments
{
    private static function resolveMethod(int $methodId): PaymentMethod
    {
        $method = PaymentMethod::query()->whereKey($methodId)->where('is_active', true)->first();

        if (! $method) {
            throw ValidationException::withMessages(['payment_method_id' => 'Choose an active payment method.']);
        }

        return $method;
    }

    private static function resolveCashMethod(int $methodId): PaymentMethod
    {
        $method = self::resolveMethod($methodId);

        if (! $method || $method->type !== 'cash') {
            throw ValidationException::withMessages(['payment_method_id' => 'Choose an active cash payment method.']);
        }

        return $method;
    }
}
