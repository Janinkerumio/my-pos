<?php

namespace App\Http\Controllers;

use App\Http\Requests\ShiftOpenRequest;
use App\Services\Shift\ShiftOpeningService;
use Illuminate\Http\JsonResponse;

class ShiftOpenController extends Controller
{
    public function __invoke(ShiftOpenRequest $request, ShiftOpeningService $shiftOpening): JsonResponse
    {
        $shift = $shiftOpening->open($request->user(), $request->validated('opening_float_cents'));

        return response()->json(['shift' => $shift]);
    }
}
