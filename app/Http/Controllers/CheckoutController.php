<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Services\Sale\SaleService;
use Illuminate\Http\JsonResponse;

class CheckoutController extends Controller
{
    public function __invoke(CheckoutRequest $request, SaleService $sales): JsonResponse
    {
        $result = $sales->checkout($request->user(), $request->validated());

        return response()->json($result, $result['success'] ? 200 : 422);
    }
}
