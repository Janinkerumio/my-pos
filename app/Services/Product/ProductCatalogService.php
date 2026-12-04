<?php

namespace App\Services\Product;

use App\Models\Category;
use App\Models\Product;
use App\Models\Tax;
use App\Models\Unit;
use App\Models\User;

class ProductCatalogService
{
    public function listing(string $search, User $user): array
    {
        return [
            'products' => Product::query()->catalogListing()
                ->when($search !== '', fn ($query) => $query->matchingSearch($search))
                ->paginate(20)->withQueryString(),
            'filters' => ['search' => $search],
            'categories' => Category::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'units' => Unit::query()->where('is_active', true)->orderBy('name')->get(['id', 'name', 'abbreviation']),
            'taxes' => Tax::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'canManage' => $user->can('products.manage'),
        ];
    }

    public function search(array $filters): array
    {
        return Product::query()->posCatalog()
            ->when(! empty($filters['q']), fn ($query) => $query->matchingSearch($filters['q'], true))
            ->inCategory($filters['category_id'] ?? null)
            ->paginate(24)->withQueryString()->toArray();
    }
}
