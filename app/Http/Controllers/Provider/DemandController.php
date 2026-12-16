<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Services\Analytics\DemandIntelligenceService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DemandController extends Controller
{
    public function __construct(private readonly DemandIntelligenceService $service) {}

    public function __invoke(Request $request): View
    {
        return view('analytics.provider', ['demand' => $this->service->summary($request->user())]);
    }
}
