<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\CarbonImmutable;

#[Fillable([
    'sale_id', 'product_id', 'name', 'barcode', 'unit_name', 'unit_price_cents', 'quantity',
    'discount_cents', 'tax_cents', 'tax_name', 'tax_rate_bps', 'tax_is_inclusive', 'line_total_cents',
])]
class SaleItem extends Model
{
    public function scopeForCompletedSalesBetween(Builder $query, CarbonImmutable $from, CarbonImmutable $to, User $user): Builder
    {
        return $query->join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->where('sales.status', Sale::STATUS_COMPLETED)
            ->whereBetween('sales.created_at', [$from, $to])
            ->when(! $user->can('sales.view-all'), fn (Builder $query): Builder => $query->where('sales.user_id', $user->id));
    }

    public function scopeTrendingBetween(Builder $query, CarbonImmutable $from, CarbonImmutable $to, User $user): Builder
    {
        return $query->forCompletedSalesBetween($from, $to, $user)
            ->select('sale_items.name as item_name')
            ->selectRaw('SUM(sale_items.quantity) as quantity, SUM(sale_items.line_total_cents) as total_cents')
            ->groupBy('sale_items.name')->orderByDesc('quantity')->orderByDesc('total_cents')->orderBy('sale_items.name')
            ->limit(5);
    }

    protected function casts(): array
    {
        return [
            'unit_price_cents' => 'integer',
            'quantity' => 'decimal:3',
            'discount_cents' => 'integer',
            'tax_cents' => 'integer',
            'tax_rate_bps' => 'integer',
            'tax_is_inclusive' => 'boolean',
            'line_total_cents' => 'integer',
        ];
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
