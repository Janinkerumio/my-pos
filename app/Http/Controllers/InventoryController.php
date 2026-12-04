<?php

namespace App\Http\Controllers;

use App\Http\Requests\InventoryIndexRequest;
use App\Http\Requests\StockAdjustmentRequest;
use App\Services\Inventory\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Inertia\Inertia;
use Inertia\Response;

class InventoryController extends Controller
{
    public function products(InventoryService $inventory): JsonResponse
    {
        return response()->json(['products' => $inventory->adjustmentOptions()]);
    }

    public function index(InventoryIndexRequest $request, InventoryService $inventory): Response
    {
        return Inertia::render('Inventory/Main', $inventory->pageData(trim($request->validated('search') ?? ''), $request->user()));
    }

    public function adjust(StockAdjustmentRequest $request, InventoryService $inventory): RedirectResponse
    {
        $inventory->adjust($request->validated(), $request->user());

        return back()->with('success', 'Stock adjustment recorded.');
    }
}
