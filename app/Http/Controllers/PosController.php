<?php

namespace App\Http\Controllers;

use App\Services\Sale\PosPageService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PosController extends Controller
{
    public function __invoke(Request $request, PosPageService $posPage): Response
    {
        return Inertia::render('Pos/Main', $posPage->pageData($request->user()));
    }
}
