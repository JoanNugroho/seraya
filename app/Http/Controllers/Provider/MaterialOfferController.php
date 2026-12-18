<?php

namespace App\Http\Controllers\Provider;

use App\Enums\MaterialCondition;
use App\Enums\OfferStatus;
use App\Enums\Thickness;
use App\Enums\Unit;
use App\Http\Controllers\Controller;
use App\Http\Requests\Material\MaterialOfferRequest;
use App\Models\MaterialCategory;
use App\Models\MaterialOffer;
use App\Models\MaterialOfferImage;
use App\Services\Material\MaterialOfferService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MaterialOfferController extends Controller
{
    public function __construct(private readonly MaterialOfferService $service) {}

    public function index(Request $request): View
    {
        $filters = ['available' => 'Di katalog', 'empty' => 'Stok habis', 'inactive' => 'Nonaktif'];
        $status = $request->query('status');
        $status = is_string($status) && isset($filters[$status]) ? $status : null;

        return view('provider.offers.index', [
            'filters' => $filters,
            'status' => $status,
            'offers' => $request->user()->offers()->with(['category', 'images', 'provider'])
                ->when($status === 'available', fn ($q) => $q->available())
                ->when($status === 'empty', fn ($q) => $q->where('quantity_available', '<=', 0))
                // Penawaran nonaktif hanya tampil di tab "Nonaktif", tidak ikut di "Semua".
                ->when($status === 'inactive',
                    fn ($q) => $q->where('status', OfferStatus::Inactive),
                    fn ($q) => $q->where('status', '!=', OfferStatus::Inactive))
                ->latest()->orderByDesc('id')->paginate(15)->withQueryString(),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', MaterialOffer::class);

        return view('provider.offers.create', $this->formOptions() + ['offer' => new MaterialOffer]);
    }

    public function store(MaterialOfferRequest $request): RedirectResponse
    {
        Gate::authorize('create', MaterialOffer::class);

        $this->service->create($request->user(), $request->validated(), $request->photos());

        return redirect()->route('provider.offers.index')->with('status', 'Penawaran tersimpan.');
    }

    public function edit(MaterialOffer $offer): View
    {
        Gate::authorize('update', $offer);

        return view('provider.offers.edit', $this->formOptions() + ['offer' => $offer->load('images')]);
    }

    public function update(MaterialOfferRequest $request, MaterialOffer $offer): RedirectResponse
    {
        Gate::authorize('update', $offer);

        $this->service->update($offer, $request->validated(), $request->photos());

        return redirect()->route('provider.offers.index')->with('status', 'Penawaran diperbarui.');
    }

    public function destroy(MaterialOffer $offer): RedirectResponse
    {
        Gate::authorize('delete', $offer);

        $pesan = $this->service->delete($offer)
            ? 'Penawaran dihapus.'
            : 'Penawaran ini sudah dipakai dalam paket atau permintaan, jadi dinonaktifkan, bukan dihapus.';

        return redirect()->route('provider.offers.index')->with('status', $pesan);
    }

    public function destroyImage(MaterialOffer $offer, MaterialOfferImage $image): RedirectResponse
    {
        Gate::authorize('update', $offer);
        abort_unless($image->offer_id === $offer->id, 404);

        $this->service->deleteImage($image);

        return redirect()->route('provider.offers.edit', $offer)->with('status', 'Foto dihapus.');
    }

    /** @return array<string, mixed> */
    private function formOptions(): array
    {
        return [
            'categories' => MaterialCategory::orderBy('name')->pluck('name', 'id'),
            'thicknesses' => Thickness::options(),
            'conditions' => MaterialCondition::options(),
            'units' => Unit::options(),
            'statuses' => OfferStatus::options(),
        ];
    }
}
