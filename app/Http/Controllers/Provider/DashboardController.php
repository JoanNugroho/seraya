<?php

namespace App\Http\Controllers\Provider;

use App\Enums\ProviderItemStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return view('provider.dashboard', [
            'jumlahPenawaran' => $user->offers()->count(),
            'permintaanMenunggu' => $user->incomingRequestItems()->where('provider_status', ProviderItemStatus::Pending)->count(),
        ]);
    }
}
