<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasActiveRecords;
use App\Models\Concerns\HasMasterFileListing;

#[Fillable(['name', 'abbreviation', 'is_active'])]
class Unit extends Model
{
    use HasActiveRecords, HasMasterFileListing;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
