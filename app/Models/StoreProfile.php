<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'address', 'operation_started_at', 'owner_name'])]
class StoreProfile extends Model
{
    protected function casts(): array
    {
        return ['operation_started_at' => 'date'];
    }

    public static function current(): ?self
    {
        return static::query()->first();
    }
}
