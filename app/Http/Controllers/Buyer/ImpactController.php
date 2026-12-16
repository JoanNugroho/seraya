<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Http\Requests\ImpactRecordRequest;
use App\Models\ProcurementRequestItem;
use App\Services\Impact\ImpactException;
use App\Services\Impact\ImpactService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ImpactController extends Controller
{
    public function __construct(private readonly ImpactService $service) {}

    public function index(Request $request): View
    {
        return view('impact.buyer', ['ringkasan' => $this->service->summaryForBuyer($request->user())]);
    }

    public function store(ImpactRecordRequest $request, ProcurementRequestItem $item): RedirectResponse
    {
        try {
            $this->service->record(
                $request->user(),
                $item,
                (float) $request->validated('quantity_received'),
                (float) $request->validated('quantity_reused'),
                $request->validated('note'),
            );
        } catch (ImpactException $e) {
            return back()->withErrors(['impact_'.$item->id => $e->getMessage()])->withInput();
        }

        return redirect()->route('buyer.procurement.show', $item->request_id)
            ->withFragment('item-'.$item->id)
            ->with('status', 'Konfirmasi dampak tersimpan.');
    }
}
