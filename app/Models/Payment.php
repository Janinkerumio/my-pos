<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\CarbonImmutable;

#[Fillable([
    'sale_id', 'payment_method_id', 'user_id', 'method_name', 'method_type', 'opens_drawer', 'amount_cents',
    'reference',
])]
class Payment extends Model
{
    public function scopeForCompletedSalesBetween(Builder $query, CarbonImmutable $from, CarbonImmutable $to, User $user): Builder
    {
        return $query->join('sales', 'sales.id', '=', 'payments.sale_id')
            ->where('sales.status', Sale::STATUS_COMPLETED)
            ->whereBetween('sales.created_at', [$from, $to])
            ->when(! $user->can('sales.view-all'), fn (Builder $query): Builder => $query->where('sales.user_id', $user->id));
    }

    protected function casts(): array
    {
        return [
            'amount_cents' => 'integer',
            'opens_drawer' => 'boolean',
        ];
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
