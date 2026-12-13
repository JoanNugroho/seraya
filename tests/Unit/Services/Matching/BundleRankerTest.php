<?php

namespace Tests\Unit\Services\Matching;

use App\DTOs\Matching\BundleAllocation;
use App\DTOs\Matching\BundleCandidate;
use App\Models\MaterialOffer;
use App\Services\Matching\BundleRanker;
use Tests\TestCase;

class BundleRankerTest extends TestCase
{
    use BuildsOffers;

    private BundleRanker $ranker;

    protected function setUp(): void
    {
        parent::setUp();
        $this->ranker = new BundleRanker(config('matching'));
    }

    /** @param  list<array{0: MaterialOffer, 1: float, 2?: float}>  $items  [offer, qty, score] */
    private function bundle(array $items): BundleCandidate
    {
        return new BundleCandidate(array_map(
            fn ($i) => new BundleAllocation($this->scored($i[0], $i[2] ?? 100), $i[1]),
            $items,
        ), 'uji');
    }

    public function test_komponen_dihitung_sesuai_rumus(): void
    {
        $b = $this->bundle([
            [$this->offer(1, 4, ['price' => 20000, 'location' => 'Laweyan, Surakarta']), 4, 100],
            [$this->offer(2, 6, ['price' => 30000, 'location' => 'Kartasura, Sukoharjo']), 4, 50],
        ]);

        [$ranked] = $this->ranker->rank([$b], 10, 'Surakarta');

        $c = $ranked->components;
        $this->assertSame(75.0, $c['kecocokan']['nilai']);      // (4×100 + 4×50) / 8
        $this->assertSame(80.0, $c['pemenuhan']['nilai']);      // 8 / 10
        $this->assertSame(100.0, $c['biaya']['nilai']);         // satu-satunya paket → termurah
        $this->assertSame(50.0, $c['lokasi']['nilai']);         // 4 dari 8 kg satu kota
        $this->assertSame(75.0, $c['jumlah_penyedia']['nilai']); // 2 penyedia
        // (40×75 + 35×80 + 10×100 + 10×50 + 5×75) / 100 = 76,75
        $this->assertSame(76.75, $ranked->finalScore);
        $this->assertSame(0.8, $ranked->fulfillmentRatio);
    }

    public function test_paket_penuh_mengalahkan_paket_sebagian(): void
    {
        $penuh = $this->bundle([[$this->offer(1, 4), 4], [$this->offer(2, 3), 3], [$this->offer(3, 5), 3]]);
        $sebagian = $this->bundle([[$this->offer(3, 5), 5], [$this->offer(1, 4), 4]]);

        $ranked = $this->ranker->rank([$sebagian, $penuh], 10, 'Surakarta');

        $this->assertSame($penuh, $ranked[0]->bundle);
    }

    public function test_biaya_relatif_terhadap_paket_termurah_dan_harga_tidak_lengkap(): void
    {
        $murah = $this->bundle([[$this->offer(1, 10, ['price' => 10000]), 10]]);
        $mahal = $this->bundle([[$this->offer(2, 10, ['price' => 20000]), 10]]);
        $tanpaHarga = $this->bundle([[$this->offer(3, 10, ['price' => null]), 10]]);

        $ranked = $this->ranker->rank([$mahal, $tanpaHarga, $murah], 10, null);
        $byOffer = [];
        foreach ($ranked as $r) {
            $byOffer[$r->bundle->allocations[0]->candidate->offer->id] = $r;
        }

        $this->assertSame(100.0, $byOffer[1]->components['biaya']['nilai']);
        $this->assertSame(50.0, $byOffer[2]->components['biaya']['nilai']);
        $this->assertSame(0.0, $byOffer[3]->components['biaya']['nilai']);
        $this->assertContains('Harga belum lengkap', $byOffer[3]->notes);
        $this->assertArrayNotHasKey('lokasi', $byOffer[1]->components); // lokasi pembeli kosong
    }

    public function test_biaya_dikeluarkan_jika_tidak_ada_harga_lengkap(): void
    {
        $b = $this->bundle([[$this->offer(1, 10, ['price' => null]), 10]]);

        [$ranked] = $this->ranker->rank([$b], 10, 'Surakarta');

        $this->assertArrayNotHasKey('biaya', $ranked->components);
    }

    public function test_maksimal_3_alternatif(): void
    {
        $bundles = [];
        foreach (range(1, 5) as $i) {
            $bundles[] = $this->bundle([[$this->offer($i, 10), $i]]);
        }

        $ranked = $this->ranker->rank($bundles, 10, null);

        $this->assertCount(3, $ranked);
        $this->assertSame([5.0, 4.0, 3.0], array_map(fn ($r) => $r->bundle->totalQuantity(), $ranked));
    }

    public function test_jumlah_penyedia_menurun_sesuai_rumus(): void
    {
        $empat = $this->bundle([[$this->offer(1, 1), 1], [$this->offer(2, 1), 1], [$this->offer(3, 1), 1], [$this->offer(4, 1), 1]]);

        [$ranked] = $this->ranker->rank([$empat], 4, null);

        $this->assertSame(25.0, $ranked->components['jumlah_penyedia']['nilai']);
    }
}
