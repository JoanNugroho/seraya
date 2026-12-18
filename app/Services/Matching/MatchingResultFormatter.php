<?php

namespace App\Services\Matching;

use App\DTOs\Matching\RankedBundle;
use App\Enums\Unit;
use App\Models\MaterialOffer;

/**
 * Tahap 5 matching: menyusun alasan yang mudah dibaca pengguna.
 */
class MatchingResultFormatter
{
    private const LABELS = [
        'kecocokan' => 'Kecocokan material',
        'pemenuhan' => 'Pemenuhan jumlah',
        'biaya' => 'Biaya',
        'lokasi' => 'Lokasi',
        'jumlah_penyedia' => 'Jumlah penyedia',
    ];

    /**
     * @return array{ringkasan: string, alasan: list<string>, peringatan: list<string>}
     */
    public function formatBundle(RankedBundle $ranked, float $needed, Unit $unit): array
    {
        $bundle = $ranked->bundle;
        $total = $bundle->totalQuantity();
        $u = $unit->label();
        $n = $bundle->providerCount();
        $percent = (int) round($ranked->fulfillmentRatio * 100);

        $ringkasan = "Memenuhi {$this->number($total)} dari {$this->number($needed)} {$u} ({$percent}%) dari {$n} penyedia.";

        $alasan = ['Skor kecocokan material '.$this->number($ranked->components['kecocokan']['nilai']).' dari 100.'];
        $cost = $bundle->estimatedCost();
        if ($cost !== null) {
            $alasan[] = 'Estimasi biaya Rp'.number_format($cost, 0, ',', '.')
                .' (rata-rata Rp'.number_format((float) $bundle->averagePrice(), 0, ',', '.')."/{$u}).";
        }
        if (isset($ranked->components['lokasi'])) {
            $alasan[] = $this->number($ranked->components['lokasi']['nilai']).'% jumlahnya dari penyedia di kota yang sama denganmu.';
        }
        $alasan[] = $n === 1 ? 'Cukup dari 1 penyedia.' : "Melibatkan {$n} penyedia.";

        $peringatan = array_values(array_filter($ranked->notes, fn ($note) => $note !== 'Harga belum lengkap'));
        $short = round($needed - $total, 2);
        if ($short > 0) {
            $peringatan[] = "Kurang {$this->number($short)} {$u} dari kebutuhan. Ini pemenuhan sebagian.";
        }
        if (in_array('Harga belum lengkap', $ranked->notes, true)) {
            $peringatan[] = 'Sebagian penyedia belum mencantumkan harga, jadi estimasi biaya belum bisa dihitung.';
        }

        return ['ringkasan' => $ringkasan, 'alasan' => $alasan, 'peringatan' => $peringatan];
    }

    /**
     * Komponen ranking dalam bentuk label yang bisa ditampilkan.
     *
     * @return list<array{label: string, nilai: float, bobot: int}>
     */
    public function components(RankedBundle $ranked): array
    {
        $rows = [];
        foreach ($ranked->components as $key => $c) {
            $rows[] = ['label' => self::LABELS[$key] ?? $key, 'nilai' => $c['nilai'], 'bobot' => $c['bobot']];
        }

        return $rows;
    }

    /**
     * @param  list<array{offer: MaterialOffer, reasons: list<string>}>  $rejected
     * @return list<array{offer_id: int, title: string, provider: ?string, alasan: string}>
     */
    public function formatRejected(array $rejected): array
    {
        return array_map(fn (array $r) => [
            'offer_id' => $r['offer']->id,
            'title' => $r['offer']->title,
            'provider' => $r['offer']->provider?->name,
            'alasan' => implode('; ', $r['reasons']),
        ], $rejected);
    }

    private function number(float $value): string
    {
        return rtrim(rtrim(number_format($value, 2, ',', '.'), '0'), ',');
    }
}
