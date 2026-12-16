<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Analytics\DemandIntelligenceService;
use App\Services\Impact\ImpactService;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function __invoke(DemandIntelligenceService $demand, ImpactService $impact): View
    {
        return view('analytics.admin', [
            'demand' => $demand->summary(),
            'ringkasan' => $impact->platformSummary(),
        ]);
    }
}
