<?php

namespace App\Http\Controllers;

use App\Http\Requests\HeldSaleStoreRequest;
use App\Services\Sale\HeldSaleService;
use App\Services\Sale\SaleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HeldSaleController extends Controller
{
    public function index(Request $request, HeldSaleService $heldSales): JsonResponse
    {
        return response()->json(['tickets' => $heldSales->tickets($request->user())]);
    }

    public function store(HeldSaleStoreRequest $request): JsonResponse
    {
        $result = SaleService::hold($request->user(), $request->validated());

        return response()->json($result, 201);
    }
}
