<?php

namespace App\Http\Controllers;

use App\Services\VisitorCounterService;
use Illuminate\Http\JsonResponse;

class VisitorCounterController extends Controller
{
    public function index(VisitorCounterService $visitorCounterService): JsonResponse
    {
        return response()->json($visitorCounterService->recordVisit());
    }
}
