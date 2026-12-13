<?php

namespace Tests\Unit\DTOs;

use App\DTOs\NeedCriteria;
use App\Enums\MaterialCondition;
use App\Enums\Thickness;
use PHPUnit\Framework\TestCase;

class NeedCriteriaTest extends TestCase
{
    public function test_form_menjadi_json_wajib_dan_preferensi(): void
    {
        $criteria = NeedCriteria::fromForm([
            'category_id' => '1', 'category_required' => '1',
            'thickness' => 'tebal', 'thickness_required' => '1',
            'condition' => 'baik',
            'color' => ' Biru ',
            'uniform_color' => '1',
        ]);

        [$required, $preferred] = $criteria->toJson();

        $this->assertSame(['category_id' => 1, 'thickness' => 'tebal', 'uniform_color' => true], $required);
        $this->assertSame(['condition' => 'baik', 'color' => 'biru'], $preferred);
    }

    public function test_round_trip_json(): void
    {
        $required = ['category_id' => 2, 'length' => 50.0, 'width' => 40.0, 'pattern' => 'polos', 'uniform_pattern' => true];
        $preferred = ['thickness' => 'sedang', 'condition' => 'sangat_baik', 'color' => 'hitam'];

        $criteria = NeedCriteria::fromJson($required, $preferred);

        $this->assertSame([$required, $preferred], $criteria->toJson());
        $this->assertTrue($criteria->dimensionRequired);
        $this->assertSame(Thickness::Sedang, $criteria->thickness);
        $this->assertFalse($criteria->thicknessRequired);
        $this->assertSame(MaterialCondition::SangatBaik, $criteria->minCondition);
        $this->assertTrue($criteria->uniformPattern);
        $this->assertFalse($criteria->uniformColor);
    }

    public function test_kunci_tak_dikenal_dan_enum_salah_diabaikan(): void
    {
        $criteria = NeedCriteria::fromJson(['thickness' => 'super', 'hacker' => 'x'], ['condition' => 'rusak', 'color' => '']);

        $this->assertSame([[], []], $criteria->toJson());
        $this->assertSame([], $criteria->filledAttributes());
    }

    public function test_null_aman(): void
    {
        $this->assertSame([[], []], NeedCriteria::fromJson(null, null)->toJson());
    }

    public function test_flag_wajib_tanpa_nilai_dianggap_bukan_syarat(): void
    {
        $criteria = NeedCriteria::fromForm(['thickness_required' => '1', 'color_required' => '1', 'dimension_required' => '1']);

        $this->assertFalse($criteria->thicknessRequired);
        $this->assertFalse($criteria->colorRequired);
        $this->assertFalse($criteria->dimensionRequired);
        $this->assertSame([[], []], $criteria->toJson());
    }

    public function test_atribut_terisi_untuk_tampilan(): void
    {
        $criteria = NeedCriteria::fromForm([
            'category_id' => 1, 'category_required' => 1,
            'length' => 100, 'dimension_required' => 1,
            'color' => 'biru',
            'uniform_color' => 1,
        ]);

        $this->assertSame([
            ['key' => 'category_id', 'label' => 'Jenis', 'required' => true],
            ['key' => 'dimension', 'label' => 'Dimensi', 'required' => true],
            ['key' => 'color', 'label' => 'Warna', 'required' => false],
            ['key' => 'uniform_color', 'label' => 'Warna seragam dalam satu paket', 'required' => true],
        ], $criteria->filledAttributes());
    }
}
