<?php

namespace Tests\Unit\Services\Matching;

use App\DTOs\NeedCriteria;
use App\Enums\MaterialCondition;
use App\Enums\Thickness;
use App\Services\Matching\CompatibilityScorer;
use Tests\TestCase;

class CompatibilityScorerTest extends TestCase
{
    use BuildsOffers;

    private CompatibilityScorer $scorer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->scorer = new CompatibilityScorer(config('matching'));
    }

    public function test_cocok_sempurna_bernilai_100(): void
    {
        $criteria = new NeedCriteria(
            categoryId: 1, thickness: Thickness::Tebal, length: 100, width: 90,
            minCondition: MaterialCondition::Baik, color: 'biru', pattern: 'polos',
        );

        $result = $this->scorer->score($this->offer(1, 4), $criteria);

        $this->assertSame(100.0, $result->score);
        $this->assertSame(['jenis', 'ketebalan', 'dimensi', 'kondisi', 'warna_pola'], array_keys($result->breakdown));
        $this->assertSame(['nilai' => 100.0, 'bobot' => 30], $result->breakdown['jenis']);
    }

    public function test_nilai_tiap_atribut_sesuai_aturan(): void
    {
        $criteria = new NeedCriteria(
            categoryId: 2,                              // beda jenis → 0
            thickness: Thickness::Sedang,               // tebal vs sedang → 50
            length: 200, width: 90,                     // 100/200=50, 90/90=100 → 75
            minCondition: MaterialCondition::SangatBaik, // baik = satu di bawah → 50
            color: 'biru', pattern: 'kotak',            // warna 100, pola 0 → 50
        );

        $result = $this->scorer->score($this->offer(1, 4), $criteria);

        $this->assertSame(0.0, $result->breakdown['jenis']['nilai']);
        $this->assertSame(50.0, $result->breakdown['ketebalan']['nilai']);
        $this->assertSame(75.0, $result->breakdown['dimensi']['nilai']);
        $this->assertSame(50.0, $result->breakdown['kondisi']['nilai']);
        $this->assertSame(50.0, $result->breakdown['warna_pola']['nilai']);
        // (30×0 + 25×50 + 20×75 + 15×50 + 10×50) / 100 = 40
        $this->assertSame(40.0, $result->score);
    }

    public function test_ketebalan_dan_kondisi_jauh_bernilai_0(): void
    {
        $criteria = new NeedCriteria(thickness: Thickness::Tipis, minCondition: MaterialCondition::SangatBaik);

        $result = $this->scorer->score($this->offer(1, 4, ['condition' => MaterialCondition::CacatRingan]), $criteria);

        $this->assertSame(0.0, $result->breakdown['ketebalan']['nilai']);
        $this->assertSame(0.0, $result->breakdown['kondisi']['nilai']);
        $this->assertSame(0.0, $result->score);
    }

    public function test_atribut_kosong_dikeluarkan_dan_bobot_dinormalisasi(): void
    {
        // Hanya jenis (30, cocok) dan ketebalan (25, beda jauh): 30×100 / 55 = 54,55
        $criteria = new NeedCriteria(categoryId: 1, thickness: Thickness::Tipis);

        $result = $this->scorer->score($this->offer(1, 4), $criteria);

        $this->assertSame(['jenis', 'ketebalan'], array_keys($result->breakdown));
        $this->assertSame(54.55, $result->score);
    }

    public function test_dimensi_penawaran_kosong_bernilai_0_dan_lebih_besar_tidak_melebihi_100(): void
    {
        $criteria = new NeedCriteria(length: 50, width: 180);

        $this->assertSame(75.0, $this->scorer->score($this->offer(1, 4), $criteria)->breakdown['dimensi']['nilai']); // 100 dan 50
        $this->assertSame(25.0, $this->scorer->score($this->offer(2, 4, ['length' => null]), $criteria)->breakdown['dimensi']['nilai']); // 0 dan 50
    }

    public function test_tanpa_atribut_skor_100(): void
    {
        $result = $this->scorer->score($this->offer(1, 4), new NeedCriteria);

        $this->assertSame(100.0, $result->score);
        $this->assertSame([], $result->breakdown);
    }
}
