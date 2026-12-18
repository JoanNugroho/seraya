<?php

namespace App\Services\Impact;

use App\Enums\ProviderItemStatus;
use App\Enums\Unit;
use App\Models\ImpactRecord;
use App\Models\ProcurementRequestItem;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * Circular Impact Tracker. Angka dampak hanya berasal dari konfirmasi pengrajin
 * (diterima dan dimanfaatkan kembali), tidak pernah dari jumlah penawaran atau pesanan.
 * Jumlah dikelompokkan per satuan dan tidak pernah dikonversi atau dijumlahkan lintas satuan.
 *
 * Bentuk ringkasan (summaryForBuyer, summaryForProvider, platformSummary):
 *
 * @phpstan-type Ringkasan array{
 *     per_satuan: array<string, array{satuan: Unit, diterima: float, dimanfaatkan: float, jumlah_item: int}>,
 *     terbaru: Collection<int, ImpactRecord>
 * }
 *
 * per_satuan berkunci nilai enum Unit ('kg', 'meter', 'lembar'); hanya satuan yang punya
 * konfirmasi yang muncul, urutannya mengikuti Unit::cases(). terbaru berisi maksimal
 * RECENT_LIMIT konfirmasi terbaru dengan relasi item.offer, item.provider, item.request.buyer
 * dan item.request.need sudah dimuat.
 */
class ImpactService
{
    public const RECENT_LIMIT = 10;

    /**
     * Simpan atau perbarui konfirmasi. Satu bagian permintaan hanya punya satu catatan.
     *
     * @throws ImpactException
     */
    public function record(User $buyer, ProcurementRequestItem $item, float $received, float $reused, ?string $note = null): ImpactRecord
    {
        if ($item->request->buyer_id !== $buyer->id) {
            throw new ImpactException('Bagian permintaan ini bukan milikmu.');
        }
        if ($item->provider_status !== ProviderItemStatus::Accepted) {
            throw new ImpactException('Dampak hanya bisa dicatat untuk material yang sudah diterima penyedia.');
        }

        $received = round($received, 2);
        $reused = round($reused, 2);
        $requested = (float) $item->requested_quantity;
        $satuan = $item->unit->label();

        if ($received <= 0) {
            throw new ImpactException('Jumlah diterima harus lebih dari 0.');
        }
        if ($received > $requested) {
            throw new ImpactException("Jumlah diterima tidak boleh melebihi jumlah yang diminta ({$this->angka($requested)} {$satuan}).");
        }
        if ($reused < 0) {
            throw new ImpactException('Jumlah dimanfaatkan tidak boleh negatif.');
        }
        if ($reused > $received) {
            throw new ImpactException('Jumlah dimanfaatkan tidak boleh melebihi jumlah diterima.');
        }

        $note = $note === null || trim($note) === '' ? null : trim($note);

        return ImpactRecord::updateOrCreate(
            ['request_item_id' => $item->id],
            [
                'quantity_received' => $received,
                'quantity_reused' => $reused,
                'unit' => $item->unit,
                'note' => $note,
                'confirmed_at' => now(),
            ],
        );
    }

    /**
     * @return Ringkasan
     */
    public function summaryForBuyer(User $buyer): array
    {
        return $this->summarize(ImpactRecord::query()
            ->whereHas('item.request', fn (Builder $q) => $q->where('buyer_id', $buyer->id)));
    }

    /**
     * Hanya bagian permintaan milik penyedia ini.
     *
     * @return Ringkasan
     */
    public function summaryForProvider(User $provider): array
    {
        return $this->summarize(ImpactRecord::query()
            ->whereHas('item', fn (Builder $q) => $q->where('provider_id', $provider->id)));
    }

    /**
     * Seluruh platform, untuk halaman analitik admin.
     *
     * @return Ringkasan
     */
    public function platformSummary(): array
    {
        return $this->summarize(ImpactRecord::query());
    }

    /**
     * @param  Builder<ImpactRecord>  $records
     * @return Ringkasan
     */
    private function summarize(Builder $records): array
    {
        $totals = (clone $records)
            ->selectRaw('unit, sum(quantity_received) as diterima, sum(quantity_reused) as dimanfaatkan, count(*) as jumlah_item')
            ->groupBy('unit')->get()->keyBy(fn ($row) => $row->getRawOriginal('unit'));

        $perSatuan = [];
        foreach (Unit::cases() as $unit) {
            if ($row = $totals->get($unit->value)) {
                $perSatuan[$unit->value] = [
                    'satuan' => $unit,
                    'diterima' => round((float) $row->diterima, 2),
                    'dimanfaatkan' => round((float) $row->dimanfaatkan, 2),
                    'jumlah_item' => (int) $row->jumlah_item,
                ];
            }
        }

        return [
            'per_satuan' => $perSatuan,
            'terbaru' => $records->with(['item.offer.images', 'item.provider', 'item.request.buyer', 'item.request.need'])
                ->latest('confirmed_at')->orderByDesc('id')->limit(self::RECENT_LIMIT)->get(),
        ];
    }

    private function angka(float $value): string
    {
        return rtrim(rtrim(number_format($value, 2, ',', '.'), '0'), ',');
    }
}
