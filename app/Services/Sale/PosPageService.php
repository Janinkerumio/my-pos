<?php

namespace App\Services\Sale;

use App\Models\Category;
use App\Models\Product;
use App\Models\PaymentMethod;
use App\Models\Shift;
use App\Models\User;

class PosPageService
{
    public function pageData(User $cashier): array
    {
        return [
            'products' => Product::query()->posCatalog()->paginate(24)->withQueryString(),
            'categories' => Category::query()->active()->orderBy('name')->get(['id', 'name']),
            'cashMethods' => PaymentMethod::query()->cashOptions()->get(['id', 'name']),
            'paymentMethods' => PaymentMethod::query()->posOptions()
                ->get(['id', 'name', 'type', 'requires_reference', 'opens_drawer']),
            'shift' => Shift::query()->openForUser($cashier)->first(),
        ];
    }
}
