<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Http\Requests\Procurement\RespondItemRequest;
use App\Models\ProcurementRequestItem;
use App\Services\Procurement\ProcurementException;
use App\Services\Procurement\ProcurementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * Bagian permintaan pengadaan yang ditujukan ke penyedia: terima atau tolak.
 */
class ProcurementItemController extends Controller
{
    public function __construct(private readonly ProcurementService $service) {}

    public function index(Request $request): View
    {
        return view('provider.requests.index', [
            'items' => $request->user()->incomingRequestItems()
                ->with(['offer', 'request.buyer', 'request.need'])
                ->orderByRaw("case when provider_status = 'pending' then 0 else 1 end")
                ->latest()
                ->paginate(20),
        ]);
    }

    public function accept(ProcurementRequestItem $item): RedirectResponse
    {
        Gate::authorize('respond', $item);

        try {
            $this->service->accept($item);
        } catch (ProcurementException $e) {
            return back()->withErrors(['procurement' => $e->getMessage()]);
        }

        return redirect()->route('provider.requests.index')->with('status', 'Permintaan diterima. Stok sudah dikurangi.');
    }

    public function reject(RespondItemRequest $request, ProcurementRequestItem $item): RedirectResponse
    {
        Gate::authorize('respond', $item);

        try {
            $this->service->reject($item, $request->validated('provider_note'));
        } catch (ProcurementException $e) {
            return back()->withErrors(['procurement' => $e->getMessage()]);
        }

        return redirect()->route('provider.requests.index')->with('status', 'Permintaan ditolak.');
    }
}
