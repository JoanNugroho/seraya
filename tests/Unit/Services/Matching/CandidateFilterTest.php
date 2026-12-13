<?php

namespace Tests\Unit\Services\Matching;

use App\DTOs\NeedCriteria;
use App\Enums\MaterialCondition;
use App\Enums\OfferStatus;
use App\Enums\Thickness;
use App\Enums\Unit;
use App\Enums\UserStatus;
use App\Services\Matching\CandidateFilter;
use Tests\TestCase;

class CandidateFilterTest extends TestCase
{
    use BuildsOffers;

    private function ids(array $offers): array
    {
        return array_map(fn ($o) => $o->id, $offers);
    }

    public function test_skenario_readme_d_katun_tipis_tidak_lolos(): void
    {
        $criteria = new NeedCriteria(categoryId: 1, categoryRequired: true, thickness: Thickness::Tebal, thicknessRequired: true);
        $offers = [
            $this->offer(1, 4), $this->offer(2, 3), $this->offer(3, 5),
            $this->offer(4, 10, ['category_id' => 2, 'thickness' => Thickness::Tipis]),
        ];

        $result = (new CandidateFilter)->filter($offers, $criteria, Unit::Kg);

        $this->assertSame([1, 2, 3], $this->ids($result->passed));
        $this->assertSame(4, $result->rejected[0]['offer']->id);
        $this->assertContains('Jenis tidak sesuai', $result->rejected[0]['reasons']);
        $this->assertContains('Ketebalan tidak sesuai', $result->rejected[0]['reasons']);
    }

    public function test_status_stok_satuan_dan_pemilik_selalu_wajib(): void
    {
        $offers = [
            $this->offer(1, 4),
            $this->offer(2, 4, ['status' => OfferStatus::Inactive]),
            $this->offer(3, 0),
            $this->offer(4, 4, ['unit' => Unit::Meter]),
            $this->offer(5, 4, [], 0, UserStatus::Inactive),
        ];

        $result = (new CandidateFilter)->filter($offers, new NeedCriteria, Unit::Kg);

        $this->assertSame([1], $this->ids($result->passed));
        $reasons = array_merge(...array_map(fn ($r) => $r['reasons'], $result->rejected));
        $this->assertContains('Penawaran tidak aktif', $reasons);
        $this->assertContains('Stok habis', $reasons);
        $this->assertContains('Satuan berbeda (meter, dibutuhkan kg)', $reasons);
        $this->assertContains('Akun penyedia nonaktif', $reasons);
    }

    public function test_atribut_preferensi_tidak_menyaring(): void
    {
        $criteria = new NeedCriteria(categoryId: 1, thickness: Thickness::Tebal, color: 'merah');
        $offers = [$this->offer(1, 4, ['category_id' => 2, 'thickness' => Thickness::Tipis])];

        $this->assertCount(1, (new CandidateFilter)->filter($offers, $criteria, Unit::Kg)->passed);
    }

    public function test_dimensi_kondisi_warna_pola_wajib(): void
    {
        $criteria = new NeedCriteria(
            length: 80, width: 90, dimensionRequired: true,
            minCondition: MaterialCondition::Baik, conditionRequired: true,
            color: 'biru', colorRequired: true,
            pattern: 'polos', patternRequired: true,
        );
        $offers = [
            $this->offer(1, 4),
            $this->offer(2, 4, ['condition' => MaterialCondition::SangatBaik]),
            $this->offer(3, 4, ['width' => 89.99]),
            $this->offer(4, 4, ['length' => null]),
            $this->offer(5, 4, ['condition' => MaterialCondition::CacatRingan]),
            $this->offer(6, 4, ['color' => 'hitam']),
            $this->offer(7, 4, ['pattern' => 'kotak']),
        ];

        $result = (new CandidateFilter)->filter($offers, $criteria, Unit::Kg);

        $this->assertSame([1, 2], $this->ids($result->passed));
        $this->assertCount(5, $result->rejected);
    }

    public function test_warna_seragam_menolak_penawaran_tanpa_warna(): void
    {
        $criteria = new NeedCriteria(uniformColor: true, uniformPattern: true);
        $offers = [$this->offer(1, 4), $this->offer(2, 4, ['color' => null]), $this->offer(3, 4, ['pattern' => null])];

        $result = (new CandidateFilter)->filter($offers, $criteria, Unit::Kg);

        $this->assertSame([1], $this->ids($result->passed));
    }
}
