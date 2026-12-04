<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Concerns\HasActiveRecords;
use App\Models\Concerns\HasMasterFileListing;

#[Fillable(['name', 'is_active'])]
class Category extends Model
{
    use HasActiveRecords, HasMasterFileListing;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
