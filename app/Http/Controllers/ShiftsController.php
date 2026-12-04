<?php

namespace App\Http\Controllers;

use App\Services\Shift\ShiftOverviewService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ShiftsController extends Controller
{
    public function index(Request $request, ShiftOverviewService $shifts): Response
    {
        return Inertia::render('Shifts/Main', $shifts->pageData($request->user()));
    }
}
