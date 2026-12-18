<?php

namespace App\Http\Controllers\Provider;

use App\Enums\ProcurementStatus;
use App\Enums\ProviderItemStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Procurement\RespondItemRequest;
use App\Models\ProcurementRequestItem;
use App\Services\Procurement\ProcurementException;
use App\Services\Procurement\ProcurementNotifier;
use App\Services\Procurement\ProcurementService;
use App\Support\NomorWhatsApp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * Bagian permintaan pengadaan yang ditujukan ke penyedia: terima atau tolak.
 */
class ProcurementItemController extends Controller
{
    public function __construct(
        private readonly ProcurementService $service,
        private readonly ProcurementNotifier $notifier,
    ) {}

    public function index(Request $request): View
    {
        $filters = ['pending' => 'Perlu dijawab', 'history' => 'Riwayat'];
        $status = $request->query('status');
        $status = is_string($status) && isset($filters[$status]) ? $status : null;

        return view('provider.requests.index', [
            'filters' => $filters,
            'status' => $status,
            'items' => $request->user()->incomingRequestItems()
                ->with(['offer.images', 'offer.category', 'request.buyer', 'request.need'])
                ->when($status === 'pending', fn ($q) => $q->awaitingResponse())
                ->when($status === 'history', fn ($q) => $q->where(fn ($q) => $q
                    ->where('provider_status', '!=', ProviderItemStatus::Pending)
                    ->orWhereRelation('request', 'status', ProcurementStatus::Cancelled)))
                ->orderByRaw("case when provider_status = 'pending' then 0 else 1 end")
                ->latest()->orderByDesc('id')->paginate(20)->withQueryString(),
        ]);
    }

    public function accept(ProcurementRequestItem $item): RedirectResponse
    {
        Gate::authorize('respond', $item);
        if (! NomorWhatsApp::valid(auth()->user()->phone)) {
            return redirect()->route('profile.edit')->withErrors(['phone' => 'Lengkapi nomor WhatsApp sebelum melanjutkan permintaan.']);
        }

        try {
            $this->service->accept($item);
        } catch (ProcurementException $e) {
            return back()->withErrors(['procurement' => $e->getMessage()]);
        }

        $this->notifier->responded($item, true);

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

        $this->notifier->responded($item, false);

        return redirect()->route('provider.requests.index')->with('status', 'Permintaan ditolak.');
    }
}
