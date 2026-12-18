<?php

namespace App\Http\Controllers\Buyer;

use App\Enums\ProcurementStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Procurement\StoreProcurementRequest;
use App\Models\MatchBundle;
use App\Models\ProcurementRequest;
use App\Services\Procurement\ProcurementException;
use App\Services\Procurement\ProcurementNotifier;
use App\Services\Procurement\ProcurementService;
use App\Support\NomorWhatsApp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProcurementController extends Controller
{
    public function __construct(
        private readonly ProcurementService $service,
        private readonly ProcurementNotifier $notifier,
    ) {}

    public function index(Request $request): View
    {
        $filters = ProcurementStatus::options();
        $status = $request->query('status');
        $status = is_string($status) && isset($filters[$status]) ? $status : null;

        return view('buyer.procurement.index', [
            'filters' => $filters,
            'status' => $status,
            'requests' => $request->user()->procurementRequests()->with(['need.category', 'items.provider'])
                ->when($status, fn ($q) => $q->where('status', $status))
                ->latest()->orderByDesc('id')->paginate(15)->withQueryString(),
        ]);
    }

    public function show(ProcurementRequest $procurement): View
    {
        Gate::authorize('view', $procurement);

        $procurement->load(['need.category', 'items.offer.images', 'items.offer.category', 'items.provider', 'items.impact']);

        return view('buyer.procurement.show', [
            'procurement' => $procurement,
            'remaining' => $this->service->remainingQuantity($procurement),
        ]);
    }

    public function store(StoreProcurementRequest $request, MatchBundle $bundle): RedirectResponse
    {
        Gate::authorize('update', $bundle->run->need);
        if (! NomorWhatsApp::valid(auth()->user()->phone)) {
            return redirect()->route('profile.edit')->withErrors(['phone' => 'Lengkapi nomor WhatsApp sebelum melanjutkan permintaan.']);
        }

        try {
            $procurement = $this->service->createFromBundle($request->user(), $bundle, $request->validated('note'));
        } catch (ProcurementException $e) {
            return back()->withErrors(['procurement' => $e->getMessage()]);
        }

        $this->notifier->newItems($request->user(), $procurement->items);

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

        $this->notifier->cancelled($procurement);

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

    public function append(Request $request, ProcurementRequest $procurement, MatchBundle $bundle): RedirectResponse
    {
        Gate::authorize('update', $procurement);
        if (! NomorWhatsApp::valid(auth()->user()->phone)) {
            return redirect()->route('profile.edit')->withErrors(['phone' => 'Lengkapi nomor WhatsApp sebelum melanjutkan permintaan.']);
        }

        try {
            $this->service->appendBundle($procurement, $bundle);
        } catch (ProcurementException $e) {
            return back()->withErrors(['procurement' => $e->getMessage()]);
        }

        $this->notifier->newItems(
            $request->user(),
            $procurement->items()->whereIn('offer_id', $bundle->items->pluck('offer_id'))->get(),
        );

        return redirect()->route('buyer.procurement.show', $procurement)->with('status', 'Paket pengganti ditambahkan ke permintaan.');
    }
}
