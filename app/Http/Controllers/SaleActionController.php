<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaleRefundRequest;
use App\Http\Requests\SaleVoidRequest;
use App\Models\Sale;
use App\Services\Sale\SaleActionService;
use Illuminate\Http\JsonResponse;

class SaleActionController extends Controller
{
    public function void(SaleVoidRequest $request, Sale $sale, SaleActionService $saleActions): JsonResponse
    {
        return response()->json(['sale' => $saleActions->void($request->user(), $sale, $request->validated())]);
    }

    public function refund(SaleRefundRequest $request, Sale $sale, SaleActionService $saleActions): JsonResponse
    {
        return response()->json(['refund' => $saleActions->refund($request->user(), $sale, $request->validated())], 201);
    }
}
