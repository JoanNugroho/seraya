<?php

namespace App\Services\Analytics;

use App\Enums\NeedStatus;
use App\Enums\OfferStatus;
use App\Enums\ProcurementStatus;
use App\Enums\Unit;
use App\Models\MaterialNeed;
use App\Models\MaterialOffer;
use App\Models\ProcurementRequest;
use App\Models\User;
use App\Services\Procurement\ProcurementService;

/**
 * Ringkasan permintaan material dari data SERAYA sendiri (bukan prediksi pasar).
 * Jumlah dikelompokkan per satuan tanpa konversi. Tidak memuat data pribadi pengrajin.
 */
class DemandIntelligenceService
{
    public const JENIS_BEBAS = 'Jenis bebas';

    private const ACTIVE = [ProcurementStatus::Pending, ProcurementStatus::PartiallyAccepted];

    public function __construct(private readonly ProcurementService $procurement) {}

    /**
     * @return array{
     *     per_kategori: list<array{kategori: string, terbuka: int, jumlah: array<string, float>, baru: int, punya_stok?: bool}>,
     *     belum_terpenuhi: array{jumlah: int, sisa: array<string, float>},
     *     paling_dicari: list<array{kategori: string, jumlah: int}>,
     *     permintaan_per_status: array<string, int>,
     *     hari: int
     * }
     */
    public function summary(?User $provider = null, int $days = 90): array
    {
        $since = now()->subDays($days);
        $needs = MaterialNeed::query()->with('category:id,name')->get();

        $rows = [];
        foreach ($needs as $need) {
            $nama = $need->category?->name ?? self::JENIS_BEBAS;
            $rows[$nama] ??= ['kategori' => $nama, 'terbuka' => 0, 'jumlah' => [], 'baru' => 0, 'category_id' => $need->category_id];
            if ($need->status === NeedStatus::Open) {
                $rows[$nama]['terbuka']++;
                $this->tambah($rows[$nama]['jumlah'], $need->unit, (float) $need->required_quantity);
            }
            if ($need->created_at >= $since) {
                $rows[$nama]['baru']++;
            }
        }
        $rows = array_filter($rows, fn ($r) => $r['terbuka'] > 0 || $r['baru'] > 0);

        $stokKategori = $provider ? MaterialOffer::query()
            ->where('provider_id', $provider->id)
            ->where('status', OfferStatus::Active)
            ->where('quantity_available', '>', 0)
            ->pluck('category_id')->all() : [];

        $perKategori = [];
        foreach ($rows as $r) {
            if ($provider) {
                $r['punya_stok'] = $r['category_id'] !== null && in_array($r['category_id'], $stokKategori, true);
            }
            unset($r['category_id']);
            $perKategori[] = $r;
        }
        usort($perKategori, fn ($a, $b) => [$b['terbuka'], $b['baru'], $a['kategori']] <=> [$a['terbuka'], $a['baru'], $b['kategori']]);

        $palingDicari = collect($perKategori)->where('baru', '>', 0)->sortByDesc('baru')->take(5)
            ->map(fn ($r) => ['kategori' => $r['kategori'], 'jumlah' => $r['baru']])->values()->all();

        return [
            'per_kategori' => $perKategori,
            'belum_terpenuhi' => $this->belumTerpenuhi(),
            'paling_dicari' => $palingDicari,
            'permintaan_per_status' => $this->permintaanPerStatus($since),
            'hari' => $days,
        ];
    }

    /** @return array{jumlah: int, sisa: array<string, float>} */
    private function belumTerpenuhi(): array
    {
        $needs = MaterialNeed::query()
            ->where('status', NeedStatus::Open)
            ->whereDoesntHave('procurementRequests', fn ($q) => $q->where('status', ProcurementStatus::Accepted))
            ->with(['procurementRequests' => fn ($q) => $q->whereIn('status', self::ACTIVE)->with('need')])
            ->get();

        $sisa = [];
        foreach ($needs as $need) {
            $aktif = $need->procurementRequests->first();
            $this->tambah($sisa, $need->unit, $aktif
                ? $this->procurement->remainingQuantity($aktif)
                : (float) $need->required_quantity);
        }

        return ['jumlah' => $needs->count(), 'sisa' => $sisa];
    }

    /** @return array<string, int> */
    private function permintaanPerStatus(\DateTimeInterface $since): array
    {
        $counts = ProcurementRequest::query()->where('created_at', '>=', $since)
            ->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        $out = [];
        foreach (ProcurementStatus::cases() as $status) {
            $out[$status->value] = (int) ($counts[$status->value] ?? 0);
        }

        return $out;
    }

    /** @param array<string, float> $target */
    private function tambah(array &$target, Unit $unit, float $jumlah): void
    {
        $target[$unit->value] = round(($target[$unit->value] ?? 0.0) + $jumlah, 2);
    }
}
