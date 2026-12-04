<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\CarbonImmutable;

#[Fillable(['product_id', 'sale_id', 'user_id', 'type', 'quantity', 'note'])]
class StockMovement extends Model
{
    public function scopeInventoryHistory(Builder $query): Builder
    {
        return $query->with(['product:id,name', 'user:id,name'])->latest('created_at')->latest('id');
    }

    public function scopeCreatedBetween(Builder $query, CarbonImmutable $from, CarbonImmutable $to): Builder
    {
        return $query->whereBetween('created_at', [$from, $to]);
    }

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:3',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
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
