<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Analytics\DashboardData;
use App\Services\Analytics\PlatformSummaryService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(PlatformSummaryService $summary, DashboardData $data): View
    {
        return view('admin.dashboard', $data->admin($summary));
    }
}
