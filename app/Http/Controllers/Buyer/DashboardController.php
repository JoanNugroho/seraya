<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return view('buyer.dashboard', [
            'jumlahKebutuhan' => $user->needs()->count(),
            'jumlahPermintaan' => $user->procurementRequests()->count(),
        ]);
    }
}
