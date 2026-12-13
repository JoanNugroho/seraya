<?php

namespace App\Http\Controllers;

use App\Http\Requests\Material\StoreReportRequest;
use App\Models\MaterialOffer;
use App\Services\Material\OfferReportService;
use App\Services\Material\ReportException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

/**
 * Pengguna melaporkan penawaran bermasalah (FR-09).
 */
class ReportController extends Controller
{
    public function store(StoreReportRequest $request, MaterialOffer $offer, OfferReportService $reports): RedirectResponse
    {
        Gate::authorize('report', $offer);

        try {
            $reports->create($request->user(), $offer, $request->validated('reason'), $request->validated('description'));
        } catch (ReportException $e) {
            return back()->withErrors(['reason' => $e->getMessage()]);
        }

        return redirect()->route('marketplace.show', $offer)->with('status', 'Terima kasih. Laporanmu akan ditinjau administrator.');
    }
}
