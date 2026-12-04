<?php

namespace App\Http\Controllers;

use App\Http\Requests\SalesIndexRequest;
use App\Models\Sale;
use App\Services\Sale\SalesPageService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SalesController extends Controller
{
    public function index(SalesIndexRequest $request, SalesPageService $sales): Response
    {
        return Inertia::render('Sales/Main', $sales->listing($request->user(), $request->validated()));
    }

    public function show(Request $request, Sale $sale, SalesPageService $sales): Response
    {
        return Inertia::render('Sales/Details', $sales->details($request->user(), $sale));
    }
}
