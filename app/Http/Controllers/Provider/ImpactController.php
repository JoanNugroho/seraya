<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Services\Impact\ImpactService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ImpactController extends Controller
{
    public function __construct(private readonly ImpactService $service) {}

    public function index(Request $request): View
    {
        return view('impact.provider', ['ringkasan' => $this->service->summaryForProvider($request->user())]);
    }
}
