<?php

namespace App\Http\Controllers;

use App\Services\PopulationStatisticsService;
use Illuminate\View\View;

class PopulationController extends Controller
{
    public function index(PopulationStatisticsService $populationService): View
    {
        $stats = $populationService->getSummary();

        return view('public.data-penduduk', compact('stats'));
    }
}
