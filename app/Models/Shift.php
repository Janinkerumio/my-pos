<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\CarbonImmutable;

#[Fillable([
    'user_id', 'status', 'opening_float', 'expected_cash', 'counted_cash', 'variance',
    'variance_approved_by', 'variance_approved_at', 'opened_at', 'closed_at',
])]
class Shift extends Model
{
    public function scopeOpenForUser(Builder $query, User $user): Builder
    {
        return $query->open()->where('user_id', $user->id)->latest('opened_at');
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_OPEN);
    }

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $query->when(! $user->can('shifts.view-all'), fn (Builder $query): Builder => $query->where('user_id', $user->id));
    }

    public function scopeOpenedBetween(Builder $query, CarbonImmutable $from, CarbonImmutable $to): Builder
    {
        return $query->whereBetween('opened_at', [$from, $to]);
    }

    public function scopeWithCompletedSalesCount(Builder $query): Builder
    {
        return $query->withCount(['sales as completed_sales_count' => fn (Builder $query): Builder => $query
            ->where('status', Sale::STATUS_COMPLETED)]);
    }

    public const STATUS_OPEN = 'open';

    public const STATUS_CLOSED = 'closed';

    protected function casts(): array
    {
        return [
            'opening_float' => 'integer',
            'expected_cash' => 'integer',
            'counted_cash' => 'integer',
            'variance' => 'integer',
            'opened_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function cashMovements(): HasMany
    {
        return $this->hasMany(CashMovement::class);
    }

    public function adjustExpectedCash(int $amountCents): void
    {
        $this->increment('expected_cash', $amountCents);
    }
}
