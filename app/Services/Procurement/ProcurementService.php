<?php

namespace App\Services\Procurement;

use App\Enums\NeedStatus;
use App\Enums\OfferStatus;
use App\Enums\ProcurementStatus;
use App\Enums\ProviderItemStatus;
use App\Models\MatchBundle;
use App\Models\MatchingRun;
use App\Models\MaterialOffer;
use App\Models\ProcurementRequest;
use App\Models\ProcurementRequestItem;
use App\Models\User;
use App\Services\Matching\CollectiveMatchingService;
use Illuminate\Support\Facades\DB;

/**
 * Permintaan pengadaan multi-penyedia (FR-07, FR-08, NFR-05).
 *
 * Stok tidak berubah saat permintaan dikirim. Stok dikurangi saat penyedia menerima,
 * di dalam transaksi dengan baris penawaran dikunci (lockForUpdate) dan update bersyarat
 * "quantity_available >= jumlah", sehingga stok tidak pernah minus.
 */
class ProcurementService
{
    private const ACTIVE = [ProcurementStatus::Pending, ProcurementStatus::PartiallyAccepted];

    public function __construct(private readonly CollectiveMatchingService $matching) {}

    public function createFromBundle(User $buyer, MatchBundle $bundle, ?string $note = null): ProcurementRequest
    {
        $bundle->loadMissing(['run.need', 'items.offer.provider']);
        $need = $bundle->run->need;

        if ($need->user_id !== $buyer->id) {
            throw new ProcurementException('Paket ini bukan milikmu.');
        }
        if ($this->rematchRequestId($bundle->run) !== null) {
            throw new ProcurementException('Paket ini hasil pencocokan ulang. Tambahkan ke permintaan asalnya.');
        }
        if ($need->status !== NeedStatus::Open) {
            throw new ProcurementException('Kebutuhan ini sudah tidak terbuka.');
        }
        if ($need->procurementRequests()->whereIn('status', self::ACTIVE)->exists()) {
            throw new ProcurementException('Kebutuhan ini sudah punya permintaan yang sedang berjalan.');
        }
        $this->ensureStillAvailable($bundle);

        return DB::transaction(function () use ($buyer, $bundle, $need, $note) {
            $request = new ProcurementRequest(['note' => $note]);
            $request->buyer_id = $buyer->id;
            $request->need_id = $need->id;
            $request->bundle_id = $bundle->id;
            $request->status = ProcurementStatus::Pending;
            $request->save();

            $this->addItems($request, $bundle);

            return $request->load('items');
        });
    }

    public function accept(ProcurementRequestItem $item): ProcurementRequestItem
    {
        return DB::transaction(function () use ($item) {
            // Baca ulang dengan kunci: jangan percaya model yang mungkin sudah usang.
            $item = ProcurementRequestItem::whereKey($item->id)->lockForUpdate()->firstOrFail();
            $this->ensureRespondable($item);

            $offer = MaterialOffer::whereKey($item->offer_id)->lockForUpdate()->firstOrFail();
            $requested = (float) $item->requested_quantity;
            $unit = $item->unit->label();

            $updated = MaterialOffer::whereKey($offer->id)
                ->where('quantity_available', '>=', $requested)
                ->decrement('quantity_available', $requested);

            if ($updated === 0) {
                throw new ProcurementException(sprintf(
                    'Stok tidak cukup: tersisa %s %s, diminta %s %s. Tolak permintaan ini atau perbarui stok.',
                    $this->number((float) $offer->quantity_available), $unit, $this->number($requested), $unit,
                ));
            }

            $item->provider_status = ProviderItemStatus::Accepted;
            $item->agreed_price = $offer->price;
            $item->responded_at = now();
            $item->save();

            $this->refreshStatus($item->request);

            return $item;
        });
    }

    public function reject(ProcurementRequestItem $item, ?string $note = null): ProcurementRequestItem
    {
        return DB::transaction(function () use ($item, $note) {
            $item = ProcurementRequestItem::whereKey($item->id)->lockForUpdate()->firstOrFail();
            $this->ensureRespondable($item);

            $item->provider_status = ProviderItemStatus::Rejected;
            $item->provider_note = $note;
            $item->responded_at = now();
            $item->save();

            $this->refreshStatus($item->request);

            return $item;
        });
    }

    public function cancel(ProcurementRequest $request): void
    {
        DB::transaction(function () use ($request) {
            $request = ProcurementRequest::whereKey($request->id)->lockForUpdate()->firstOrFail();

            if ($request->status === ProcurementStatus::Cancelled) {
                throw new ProcurementException('Permintaan ini sudah dibatalkan.');
            }
            if ($request->items()->where('provider_status', ProviderItemStatus::Accepted)->exists()) {
                throw new ProcurementException('Permintaan tidak bisa dibatalkan karena sudah ada penyedia yang menerima.');
            }

            $request->status = ProcurementStatus::Cancelled;
            $request->save();
        });
    }

    /** Sisa kebutuhan = jumlah kebutuhan − diterima − masih menunggu. */
    public function remainingQuantity(ProcurementRequest $request): float
    {
        $committed = $request->items()
            ->whereIn('provider_status', [ProviderItemStatus::Accepted, ProviderItemStatus::Pending])
            ->sum('requested_quantity');

        return max(0.0, round((float) $request->need->required_quantity - (float) $committed, 2));
    }

    /**
     * Matching ulang untuk sisa kebutuhan, tanpa penawaran yang sudah ada di permintaan.
     */
    public function rematch(ProcurementRequest $request): MatchingRun
    {
        if (in_array($request->status, [ProcurementStatus::Cancelled, ProcurementStatus::Accepted], true)) {
            throw new ProcurementException('Pencocokan ulang hanya untuk permintaan yang masih berjalan atau ditolak.');
        }
        if ($request->need->status !== NeedStatus::Open) {
            throw new ProcurementException('Kebutuhan ini sudah tidak terbuka.');
        }

        $remaining = $this->remainingQuantity($request);
        if ($remaining <= 0) {
            throw new ProcurementException('Tidak ada sisa kebutuhan yang perlu dicarikan.');
        }

        $covered = [];
        $criteria = $request->need->criteria();
        if (count($criteria->fabrics) > 1) {
            $existing = $request->items()->with('offer.category')
                ->whereIn('provider_status', [ProviderItemStatus::Accepted, ProviderItemStatus::Pending])->get();
            foreach ($existing as $item) {
                $covered[] = $criteria->fabricIndex($item->offer);
            }
        }

        return $this->matching->run(
            $request->need,
            quantity: $remaining,
            excludeOfferIds: $request->items()->pluck('offer_id')->all(),
            forRequestId: $request->id,
            covered: $covered,
        );
    }

    /** Menambahkan paket hasil pencocokan ulang ke permintaan asalnya. */
    public function appendBundle(ProcurementRequest $request, MatchBundle $bundle): ProcurementRequest
    {
        $bundle->loadMissing(['run', 'items.offer.provider']);

        if ($this->rematchRequestId($bundle->run) !== $request->id) {
            throw new ProcurementException('Paket ini bukan hasil pencocokan ulang untuk permintaan ini.');
        }
        if ($request->status === ProcurementStatus::Cancelled) {
            throw new ProcurementException('Permintaan ini sudah dibatalkan.');
        }
        if ((float) $bundle->total_quantity > $this->remainingQuantity($request) + 0.001) {
            throw new ProcurementException('Paket ini melebihi sisa kebutuhan. Jalankan pencocokan ulang lagi.');
        }
        $this->ensureStillAvailable($bundle, $request);

        return DB::transaction(function () use ($request, $bundle) {
            $this->addItems($request, $bundle);
            $this->refreshStatus($request);

            return $request->load('items');
        });
    }

    private function addItems(ProcurementRequest $request, MatchBundle $bundle): void
    {
        foreach ($bundle->items as $bundleItem) {
            $item = new ProcurementRequestItem([
                'offer_id' => $bundleItem->offer_id,
                'provider_id' => $bundleItem->offer->provider_id,
                'requested_quantity' => $bundleItem->allocated_quantity,
                'unit' => $bundleItem->unit,
            ]);
            $item->provider_status = ProviderItemStatus::Pending;
            $request->items()->save($item);
        }
    }

    /** Stok bisa berubah antara matching dan pengiriman; periksa ulang sebelum mengirim. */
    private function ensureStillAvailable(MatchBundle $bundle, ?ProcurementRequest $request = null): void
    {
        $criteria = $bundle->run->need->criteria();
        $missing = array_keys($criteria->fabrics);
        if ($request && $criteria->categoryRequired && $missing) {
            foreach ($request->items()->with('offer.category')->whereIn('provider_status', [ProviderItemStatus::Pending, ProviderItemStatus::Accepted])->get() as $existing) {
                $missing = array_diff($missing, [$criteria->fabricIndex($existing->offer)]);
            }
        }
        foreach ($bundle->items as $bundleItem) {
            $offer = $bundleItem->offer->fresh(['provider', 'category']);
            if ($criteria->categoryRequired) {
                if (! $criteria->matchesFabric($offer)) {
                    throw new ProcurementException('Jenis kain berubah. Jalankan pencocokan lagi.');
                }
                $missing = array_diff($missing, [$criteria->fabricIndex($offer)]);
            }
            $ok = $offer->status === OfferStatus::Active
                && $offer->provider->isActive()
                && (float) $offer->quantity_available >= (float) $bundleItem->allocated_quantity;

            if (! $ok) {
                throw new ProcurementException("Stok {$offer->title} berubah sejak matching. Jalankan matching lagi.");
            }
        }
        if ($criteria->categoryRequired && $missing) {
            throw new ProcurementException('Paket belum memuat semua jenis wajib. Jalankan pencocokan lagi.');
        }
    }

    private function ensureRespondable(ProcurementRequestItem $item): void
    {
        if ($item->provider_status !== ProviderItemStatus::Pending) {
            throw new ProcurementException('Bagian ini sudah direspons.');
        }
        if ($item->request->status === ProcurementStatus::Cancelled) {
            throw new ProcurementException('Permintaan ini sudah dibatalkan pengrajin.');
        }
    }

    /** Status permintaan dihitung dari status item; kebutuhan terpenuhi jika diterima ≥ kebutuhan. */
    private function refreshStatus(ProcurementRequest $request): void
    {
        $statuses = $request->items()->pluck('provider_status')
            ->map(fn ($s) => $s instanceof ProviderItemStatus ? $s : ProviderItemStatus::from($s));

        $accepted = $statuses->filter(fn ($s) => $s === ProviderItemStatus::Accepted)->count();
        $pending = $statuses->filter(fn ($s) => $s === ProviderItemStatus::Pending)->count();
        $total = $statuses->count();

        $request->status = match (true) {
            $total > 0 && $accepted === $total => ProcurementStatus::Accepted,
            $accepted === 0 && $pending === 0 => ProcurementStatus::Rejected,
            $accepted > 0 => ProcurementStatus::PartiallyAccepted,
            default => ProcurementStatus::Pending,
        };
        $request->save();

        $need = $request->need()->lockForUpdate()->first();
        $acceptedQty = ProcurementRequestItem::query()
            ->where('provider_status', ProviderItemStatus::Accepted)
            ->whereHas('request', fn ($q) => $q->where('need_id', $need->id))
            ->sum('requested_quantity');

        if ((float) $acceptedQty >= (float) $need->required_quantity - 0.001 && $need->status === NeedStatus::Open) {
            $need->status = NeedStatus::Fulfilled;
            $need->save();
        }
    }

    private function rematchRequestId(MatchingRun $run): ?int
    {
        return $run->matching_parameters['pencocokan_ulang']['permintaan_id'] ?? null;
    }

    private function number(float $value): string
    {
        return rtrim(rtrim(number_format($value, 2, ',', '.'), '0'), ',');
    }
}
