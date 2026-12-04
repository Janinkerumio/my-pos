<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['refund_id', 'sale_item_id', 'name', 'quantity', 'amount_cents'])]
class RefundItem extends Model
{
    protected function casts(): array
    {
        return [
            'amount_cents' => 'integer',
            'quantity' => 'decimal:3',
        ];
    }

    public function refund(): BelongsTo
    {
        return $this->belongsTo(Refund::class);
    }
}
