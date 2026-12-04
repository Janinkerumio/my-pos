<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Concerns\HasActiveRecords;
use App\Models\Concerns\HasMasterFileListing;

#[Fillable(['category_id', 'unit_id', 'tax_id', 'name', 'barcode', 'price_cents', 'track_stock', 'stock', 'is_active'])]
class Product extends Model
{
    use HasActiveRecords, HasMasterFileListing;

    public function scopeCatalogListing(Builder $query): Builder
    {
        return $query->with(['category:id,name', 'unit:id,name,abbreviation', 'tax:id,name'])
            ->orderBy('name');
    }

    public function scopePosCatalog(Builder $query): Builder
    {
        return $query->active()->with([
            'category:id,name', 'unit:id,name,abbreviation', 'tax:id,name,rate_bps,is_inclusive',
        ])->orderBy('name');
    }

    public function scopeMatchingSearch(Builder $query, string $search, bool $partialBarcode = false): Builder
    {
        return $query->where(fn (Builder $query): Builder => $query->where('name', 'like', "%{$search}%")
            ->orWhere('barcode', $partialBarcode ? 'like' : '=', $partialBarcode ? "%{$search}%" : $search));
    }

    public function scopeInCategory(Builder $query, int|string|null $categoryId): Builder
    {
        return $query->when($categoryId, fn (Builder $query, int|string $id): Builder => $query->where('category_id', $id));
    }

    public function scopeTrackedInventory(Builder $query, string $search = ''): Builder
    {
        return $query->active()->where('track_stock', true)
            ->with('unit:id,name,abbreviation')
            ->when($search !== '', fn (Builder $query): Builder => $query->where(
                fn (Builder $query): Builder => $query->where('name', 'like', "%{$search}%")
                    ->orWhere('barcode', 'like', "%{$search}%"),
            ))->orderBy('name');
    }

    protected function casts(): array
    {
        return [
            'price_cents' => 'integer',
            'track_stock' => 'boolean',
            'stock' => 'decimal:3',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function tax(): BelongsTo
    {
        return $this->belongsTo(Tax::class);
    }

    public function deactivate(): void
    {
        $this->update(['is_active' => false]);
    }

    public function restoreStock(float|int|string $quantity): void
    {
        $this->increment('stock', $quantity);
    }
}
