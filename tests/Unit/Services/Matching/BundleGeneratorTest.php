<?php

namespace Tests\Unit\Services\Matching;

use App\DTOs\Matching\BundleCandidate;
use App\DTOs\NeedCriteria;
use App\Services\Matching\BundleGenerator;
use Tests\TestCase;

class BundleGeneratorTest extends TestCase
{
    use BuildsOffers;

    private BundleGenerator $generator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->generator = new BundleGenerator(config('matching'));
    }

    /** @param  list<BundleCandidate>  $bundles */
    private function assertAllocationsWithinStock(array $bundles): void
    {
        foreach ($bundles as $bundle) {
            foreach ($bundle->allocations as $a) {
                $this->assertGreaterThan(0, $a->quantity);
                $this->assertLessThanOrEqual((float) $a->candidate->offer->quantity_available, $a->quantity);
            }
        }
    }

    public function test_skenario_readme_total_tepat_10_kg(): void
    {
        $candidates = [
            $this->scored($this->offer(1, 4, ['location' => 'Laweyan, Surakarta'])),
            $this->scored($this->offer(2, 3, ['location' => 'Kartasura, Sukoharjo'])),
            $this->scored($this->offer(3, 5, ['location' => 'Colomadu, Karanganyar'])),
        ];

        $bundles = $this->generator->generate($candidates, 10, new NeedCriteria, 'Surakarta');

        $full = array_values(array_filter($bundles, fn (BundleCandidate $b) => $b->totalQuantity() === 10.0));
        $this->assertNotEmpty($full);
        $this->assertSame(3, $full[0]->providerCount());
        foreach ($bundles as $bundle) {
            $this->assertLessThanOrEqual(10.0, $bundle->totalQuantity());
        }
        $this->assertAllocationsWithinStock($bundles);
    }

    public function test_paket_berbeda_semua_dan_ada_alternatif(): void
    {
        $candidates = [$this->scored($this->offer(1, 4)), $this->scored($this->offer(2, 3)), $this->scored($this->offer(3, 5))];

        $bundles = $this->generator->generate($candidates, 10, new NeedCriteria, null);

        $signatures = array_map(fn (BundleCandidate $b) => $b->signature(), $bundles);
        $this->assertSame($signatures, array_values(array_unique($signatures)));
        $this->assertGreaterThan(1, count($bundles));
    }

    public function test_stok_kurang_menghasilkan_pemenuhan_sebagian(): void
    {
        $candidates = [$this->scored($this->offer(1, 2)), $this->scored($this->offer(2, 3))];

        $bundles = $this->generator->generate($candidates, 10, new NeedCriteria, null);

        $this->assertSame(5.0, max(array_map(fn (BundleCandidate $b) => $b->totalQuantity(), $bundles)));
        $this->assertAllocationsWithinStock($bundles);
    }

    public function test_maksimal_4_penyedia_dan_satu_penyedia_banyak_penawaran_dihitung_satu(): void
    {
        $candidates = [];
        foreach (range(1, 6) as $i) {
            $candidates[] = $this->scored($this->offer($i, 1));
        }
        // Penyedia 1 punya dua penawaran tambahan.
        $candidates[] = $this->scored($this->offer(7, 1, [], 1));
        $candidates[] = $this->scored($this->offer(8, 1, [], 1));

        $bundles = $this->generator->generate($candidates, 10, new NeedCriteria, null);

        foreach ($bundles as $bundle) {
            $this->assertLessThanOrEqual(4, $bundle->providerCount());
        }
        $this->assertSame(6.0, max(array_map(fn (BundleCandidate $b) => $b->totalQuantity(), $bundles)));
    }

    public function test_warna_seragam_tidak_mencampur_warna(): void
    {
        $candidates = [
            $this->scored($this->offer(1, 4, ['color' => 'biru'])),
            $this->scored($this->offer(2, 4, ['color' => 'hitam'])),
            $this->scored($this->offer(3, 3, ['color' => 'biru'])),
            $this->scored($this->offer(4, 5, ['color' => 'hitam'])),
        ];

        $bundles = $this->generator->generate($candidates, 10, new NeedCriteria(uniformColor: true), null);

        $this->assertNotEmpty($bundles);
        foreach ($bundles as $bundle) {
            $colors = array_unique(array_map(fn ($a) => $a->candidate->offer->color, $bundle->allocations));
            $this->assertCount(1, $colors, 'Satu paket berisi lebih dari satu warna');
            $this->assertLessThan(10.0, $bundle->totalQuantity());
        }
    }

    public function test_tanpa_warna_seragam_boleh_campur(): void
    {
        $candidates = [$this->scored($this->offer(1, 6, ['color' => 'biru'])), $this->scored($this->offer(2, 6, ['color' => 'hitam']))];

        $bundles = $this->generator->generate($candidates, 10, new NeedCriteria, null);

        $this->assertSame(10.0, max(array_map(fn (BundleCandidate $b) => $b->totalQuantity(), $bundles)));
    }

    public function test_kebutuhan_pecahan_dialokasikan_dua_desimal(): void
    {
        $candidates = [$this->scored($this->offer(1, 3.33)), $this->scored($this->offer(2, 10))];

        $bundles = $this->generator->generate($candidates, 7.5, new NeedCriteria, null);

        foreach ($bundles as $bundle) {
            $this->assertLessThanOrEqual(7.5, $bundle->totalQuantity());
        }
        $this->assertContains(7.5, array_map(fn (BundleCandidate $b) => $b->totalQuantity(), $bundles));
        $this->assertAllocationsWithinStock($bundles);
    }

    public function test_tanpa_kandidat_tanpa_paket(): void
    {
        $this->assertSame([], $this->generator->generate([], 10, new NeedCriteria, null));
    }
}
