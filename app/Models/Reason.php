<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasActiveRecords;
use App\Models\Concerns\HasMasterFileListing;

#[Fillable(['type', 'name', 'is_active'])]
class Reason extends Model
{
    use HasActiveRecords, HasMasterFileListing;

    public function scopeActiveOfTypes(Builder $query, array $types): Builder
    {
        return $query->active()->whereIn('type', $types)->orderBy('name');
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

}
