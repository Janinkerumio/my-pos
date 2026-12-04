<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductSearchRequest;
use App\Services\Product\ProductCatalogService;
use Illuminate\Http\JsonResponse;

class ProductSearchController extends Controller
{
    public function __invoke(ProductSearchRequest $request, ProductCatalogService $products): JsonResponse
    {
        return response()->json(['products' => $products->search($request->validated())]);
    }
}
