<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait HasMasterFileListing
{
    public function scopeForMasterFile(Builder $query): Builder
    {
        return $query->orderBy('id');
    }
}
