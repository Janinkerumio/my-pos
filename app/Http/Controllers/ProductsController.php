<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductDataRequest;
use App\Http\Requests\ProductIndexRequest;
use App\Models\Product;
use App\Services\Product\ProductCatalogService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ProductsController extends Controller
{
    public function index(ProductIndexRequest $request, ProductCatalogService $products): Response
    {
        return Inertia::render('Products/Main', $products->listing(
            trim($request->validated('search') ?? ''),
            $request->user(),
        ));
    }

    public function store(ProductDataRequest $request): RedirectResponse
    {
        Product::create($request->validated());

        return back()->with('success', 'Product created.');
    }

    public function update(ProductDataRequest $request, Product $product): RedirectResponse
    {
        $product->update($request->validated());

        return back()->with('success', 'Product updated.');
    }

    public function deactivate(Product $product): RedirectResponse
    {
        $product->deactivate();

        return back()->with('success', 'Product deactivated.');
    }
}
