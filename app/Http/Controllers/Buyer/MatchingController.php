<?php

namespace App\Http\Controllers\Buyer;

use App\Enums\NeedStatus;
use App\Enums\ProcurementStatus;
use App\Http\Controllers\Controller;
use App\Models\MatchingRun;
use App\Models\MaterialNeed;
use App\Models\ProcurementRequest;
use App\Services\Matching\CollectiveMatchingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * Menjalankan Collective Fabric Matching untuk kebutuhan milik pengrajin dan menampilkan hasilnya.
 */
class MatchingController extends Controller
{
    public function store(MaterialNeed $need, CollectiveMatchingService $matching): RedirectResponse
    {
        Gate::authorize('update', $need);

        if ($need->status !== NeedStatus::Open) {
            return redirect()->route('buyer.needs.show', $need)
                ->withErrors(['matching' => 'Matching hanya bisa dijalankan untuk kebutuhan yang masih terbuka.']);
        }

        $run = $matching->run($need);

        return redirect()->route('buyer.matching.show', $run);
    }

    public function show(MatchingRun $run): View
    {
        Gate::authorize('view', $run->need);

        $run->load(['need.category', 'bundles.items.offer.provider', 'bundles.items.offer.category', 'bundles.items.offer.images']);
        $rematchFor = $run->matching_parameters['pencocokan_ulang']['permintaan_id'] ?? null;

        return view('matching.show', [
            'run' => $run,
            'need' => $run->need,
            'rematchRequest' => $rematchFor ? ProcurementRequest::find($rematchFor) : null,
            'activeRequest' => $run->need->procurementRequests()
                ->whereIn('status', [ProcurementStatus::Pending, ProcurementStatus::PartiallyAccepted])->first(),
            'labels' => [
                'kecocokan' => 'Kecocokan material', 'pemenuhan' => 'Pemenuhan jumlah', 'biaya' => 'Biaya',
                'lokasi' => 'Lokasi', 'jumlah_penyedia' => 'Jumlah penyedia',
            ],
        ]);
    }
}
