<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasActiveRecords;
use App\Models\Concerns\HasMasterFileListing;

#[Fillable(['name', 'code', 'type', 'requires_reference', 'opens_drawer', 'is_system', 'is_active', 'sort_order'])]
class PaymentMethod extends Model
{
    use HasActiveRecords, HasMasterFileListing;

    public function scopeCashOptions(Builder $query): Builder
    {
        return $query->active()->where('type', 'cash')->orderBy('name');
    }

    public function scopePosOptions(Builder $query): Builder
    {
        return $query->active()->orderBy('sort_order')->orderBy('name');
    }

    protected function casts(): array
    {
        return [
            'requires_reference' => 'boolean',
            'opens_drawer' => 'boolean',
            'is_system' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

}
