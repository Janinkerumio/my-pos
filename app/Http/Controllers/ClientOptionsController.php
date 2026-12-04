<?php

namespace App\Http\Controllers;

use App\Services\ClientOptionsService;
use Illuminate\Http\JsonResponse;

class ClientOptionsController extends Controller
{
    public function __invoke(ClientOptionsService $options): JsonResponse
    {
        return response()->json($options->forPos());
    }
}
