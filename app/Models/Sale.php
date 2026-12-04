<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\CarbonImmutable;

#[Fillable([
    'client_uuid', 'receipt_no', 'shift_id', 'user_id', 'status', 'voided_by', 'void_approved_by',
    'voided_at', 'void_reason', 'subtotal_cents', 'discount_total_cents', 'tax_total_cents',
    'total_cents', 'tendered_cents', 'change_due_cents',
])]
class Sale extends Model
{
    public function scopeHistoryVisibleTo(Builder $query, User $user): Builder
    {
        return $query->whereIn('status', [self::STATUS_COMPLETED, self::STATUS_VOID])
            ->when(! $user->can('sales.view-all'), fn (Builder $query): Builder => $query->where('user_id', $user->id));
    }

    public function scopeCompletedBetween(Builder $query, CarbonImmutable $from, CarbonImmutable $to, User $user): Builder
    {
        return $query->where('sales.status', self::STATUS_COMPLETED)
            ->whereBetween('sales.created_at', [$from, $to])
            ->when(! $user->can('sales.view-all'), fn (Builder $query): Builder => $query->where('sales.user_id', $user->id));
    }

    public const STATUS_DRAFT = 'draft';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_FAILED = 'failed';

    public const STATUS_VOID = 'void';

    protected function casts(): array
    {
        return [
            'subtotal_cents' => 'integer',
            'discount_total_cents' => 'integer',
            'tax_total_cents' => 'integer',
            'total_cents' => 'integer',
            'tendered_cents' => 'integer',
            'change_due_cents' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(Refund::class);
    }
}
