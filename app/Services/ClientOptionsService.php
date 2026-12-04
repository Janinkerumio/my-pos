<?php

namespace App\Services;

use App\Models\Category;
use App\Models\PaymentMethod;
use App\Models\Reason;
use App\Models\Tax;
use App\Models\Unit;

class ClientOptionsService
{
    public function forPos(): array
    {
        return [
            'paymentMethods' => PaymentMethod::query()->posOptions()->get(),
            'taxes' => Tax::query()->active()->orderBy('name')->get(),
            'categories' => Category::query()->active()->orderBy('name')->get(),
            'units' => Unit::query()->active()->orderBy('name')->get(),
            'reasons' => Reason::query()->active()->orderBy('type')->orderBy('name')->get(),
        ];
    }
}
