<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Procurement\StoreProcurementRequest;
use App\Models\MatchBundle;
use App\Models\ProcurementRequest;
use App\Services\Procurement\ProcurementException;
use App\Services\Procurement\ProcurementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProcurementController extends Controller
{
    public function __construct(private readonly ProcurementService $service) {}

    public function index(Request $request): View
    {
        return view('buyer.procurement.index', [
            'requests' => $request->user()->procurementRequests()->with('need')->withCount('items')->latest()->paginate(15),
        ]);
    }

    public function show(ProcurementRequest $procurement): View
    {
        Gate::authorize('view', $procurement);

        $procurement->load(['need', 'items.offer', 'items.provider']);

        return view('buyer.procurement.show', [
            'procurement' => $procurement,
            'remaining' => $this->service->remainingQuantity($procurement),
        ]);
    }

    public function store(StoreProcurementRequest $request, MatchBundle $bundle): RedirectResponse
    {
        Gate::authorize('update', $bundle->run->need);

        try {
            $procurement = $this->service->createFromBundle($request->user(), $bundle, $request->validated('note'));
        } catch (ProcurementException $e) {
            return back()->withErrors(['procurement' => $e->getMessage()]);
        }

        return redirect()->route('buyer.procurement.show', $procurement)->with('status', 'Permintaan terkirim ke penyedia.');
    }

    public function cancel(ProcurementRequest $procurement): RedirectResponse
    {
        Gate::authorize('update', $procurement);

        try {
            $this->service->cancel($procurement);
        } catch (ProcurementException $e) {
            return back()->withErrors(['procurement' => $e->getMessage()]);
        }

        return redirect()->route('buyer.procurement.show', $procurement)->with('status', 'Permintaan dibatalkan.');
    }

    public function rematch(ProcurementRequest $procurement): RedirectResponse
    {
        Gate::authorize('update', $procurement);

        try {
            $run = $this->service->rematch($procurement);
        } catch (ProcurementException $e) {
            return back()->withErrors(['procurement' => $e->getMessage()]);
        }

        return redirect()->route('buyer.matching.show', $run);
    }

    public function append(ProcurementRequest $procurement, MatchBundle $bundle): RedirectResponse
    {
        Gate::authorize('update', $procurement);

        try {
            $this->service->appendBundle($procurement, $bundle);
        } catch (ProcurementException $e) {
            return back()->withErrors(['procurement' => $e->getMessage()]);
        }

        return redirect()->route('buyer.procurement.show', $procurement)->with('status', 'Paket pengganti ditambahkan ke permintaan.');
    }
}
