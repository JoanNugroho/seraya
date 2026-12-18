<?php

namespace App\Services\Analytics;

use App\Enums\NeedStatus;
use App\Enums\OfferStatus;
use App\Enums\ProcurementStatus;
use App\Enums\ProviderItemStatus;
use App\Enums\Unit;
use App\Models\MaterialNeed;
use App\Models\MaterialOffer;
use App\Models\ProcurementRequest;
use App\Models\User;

/**
 * Ringkasan permintaan material dari data SERAYA sendiri (bukan prediksi pasar).
 * Jumlah dikelompokkan per satuan tanpa konversi. Tidak memuat data pribadi pengrajin.
 */
class DemandIntelligenceService
{
    public const JENIS_BEBAS = 'Jenis bebas';

    private const ACTIVE = [ProcurementStatus::Pending, ProcurementStatus::PartiallyAccepted];

    /**
     * @return array{
     *     per_kategori: list<array{kategori: string, terbuka: int, jumlah: array<string, float>, baru: int, disetujui?: array<string, float>, menunggu?: array<string, float>, sisa?: array<string, float>, punya_stok?: bool}>,
     *     belum_terpenuhi: array{jumlah: int, sisa: array<string, float>},
     *     paling_dicari: list<array{kategori: string, jumlah: int}>,
     *     permintaan_per_status: array<string, int>,
     *     hari: int
     * }
     */
    public function summary(?User $provider = null, int $days = 90): array
    {
        $since = now()->subDays($days);
        // Hitung jumlah per permintaan sekaligus agar tidak membaca item satu per satu.
        $needs = MaterialNeed::query()->with([
            'category:id,name',
            'procurementRequests' => fn ($q) => $q
                ->whereIn('status', [...self::ACTIVE, ProcurementStatus::Accepted])
                ->withSum(['items as disetujui' => fn ($items) => $items
                    ->where('provider_status', ProviderItemStatus::Accepted)], 'requested_quantity')
                ->withSum(['items as menunggu' => fn ($items) => $items
                    ->where('provider_status', ProviderItemStatus::Pending)], 'requested_quantity'),
        ])->get();

        $belum = ['jumlah' => 0, 'sisa' => []];

        $rows = [];
        foreach ($needs as $need) {
            $nama = $need->category?->name ?? match (count($need->criteria()->fabrics)) {
                0 => self::JENIS_BEBAS,
                1 => 'Kain lainnya',
                default => 'Campur kain',
            };
            $rows[$nama] ??= ['kategori' => $nama, 'terbuka' => 0, 'jumlah' => [], 'baru' => 0, 'category_id' => $need->category_id];
            if ($need->status === NeedStatus::Open) {
                $rows[$nama]['terbuka']++;
                $awal = (float) $need->required_quantity;
                $this->tambah($rows[$nama]['jumlah'], $need->unit, $awal);

                // Seperti ProcurementService::remainingQuantity, bagian yang sedang
                // menunggu respons belum bisa dicari lagi. Pisahkan dari persetujuan.
                $selesai = $need->procurementRequests->contains('status', ProcurementStatus::Accepted);
                $aktif = $need->procurementRequests->first();
                $disetujui = $selesai ? $awal : min($awal, (float) $aktif?->disetujui);
                $menunggu = $selesai ? 0.0 : min($awal - $disetujui, (float) $aktif?->menunggu);
                $sisa = max(0.0, round($awal - $disetujui - $menunggu, 2));
                if (! $selesai) {
                    $belum['jumlah']++;
                    $this->tambah($belum['sisa'], $need->unit, $sisa);
                }

                if (! $provider) {
                    foreach (['disetujui' => $disetujui, 'menunggu' => $menunggu, 'sisa' => $sisa] as $key => $nilai) {
                        $rows[$nama][$key] ??= [];
                        $this->tambah($rows[$nama][$key], $need->unit, $nilai);
                    }
                }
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
            'belum_terpenuhi' => $belum,
            'paling_dicari' => $palingDicari,
            'permintaan_per_status' => $this->permintaanPerStatus($since),
            'hari' => $days,
        ];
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
