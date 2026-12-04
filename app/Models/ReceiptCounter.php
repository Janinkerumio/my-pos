<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['counter_date', 'last_number'])]
class ReceiptCounter extends Model
{
    protected function casts(): array
    {
        return [
            'counter_date' => 'date',
            'last_number' => 'integer',
        ];
    }
}
