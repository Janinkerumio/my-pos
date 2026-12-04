<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Services\Sale\SaleReceiptService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ReceiptPrintController extends Controller
{
    public function show(Request $request, Sale $sale, SaleReceiptService $receipts): Response
    {
        abort_unless($request->user()->can('sales.reprint'), 403);
        abort_unless($request->user()->can('sales.view-all') || $sale->user_id === $request->user()->id, 403);
        abort_unless(in_array($sale->status, [Sale::STATUS_COMPLETED, Sale::STATUS_VOID], true), 404);

        return response()->view('receipts.print', ['receipt' => $receipts->data($sale)]);
    }
}
