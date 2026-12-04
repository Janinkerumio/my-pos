<?php

namespace App\Http\Controllers;

use App\Http\Requests\ShiftCashMovementRequest;
use App\Http\Requests\ShiftCloseRequest;
use App\Services\Shift\ShiftCashControlService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShiftCashControlController extends Controller
{
    public function current(Request $request, ShiftCashControlService $cashControl): JsonResponse
    {
        return response()->json(['shift' => $cashControl->current($request->user())]);
    }

    public function movement(ShiftCashMovementRequest $request, ShiftCashControlService $cashControl): JsonResponse
    {
        return response()->json(['movement' => $cashControl->recordMovement($request->user(), $request->validated())], 201);
    }

    public function close(ShiftCloseRequest $request, ShiftCashControlService $cashControl): JsonResponse
    {
        return response()->json(['shift' => $cashControl->close($request->user(), $request->validated())]);
    }
}
