<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['shift_id', 'user_id', 'reason_id', 'type', 'amount_cents', 'reason'])]
class CashMovement extends Model
{
    protected function casts(): array
    {
        return [
            'amount_cents' => 'integer',
        ];
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reasonRecord(): BelongsTo
    {
        return $this->belongsTo(Reason::class, 'reason_id');
    }
}
