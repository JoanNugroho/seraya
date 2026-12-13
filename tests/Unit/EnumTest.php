<?php

namespace Tests\Unit;

use App\Enums\MaterialCondition;
use App\Enums\Thickness;
use App\Enums\Unit;
use App\Enums\UserRole;
use PHPUnit\Framework\TestCase;

class EnumTest extends TestCase
{
    public function test_level_ketebalan_dan_kondisi_berurutan(): void
    {
        $this->assertLessThan(Thickness::Sedang->level(), Thickness::Tipis->level());
        $this->assertLessThan(Thickness::Tebal->level(), Thickness::Sedang->level());

        $this->assertGreaterThan(MaterialCondition::Baik->level(), MaterialCondition::SangatBaik->level());
        $this->assertGreaterThan(MaterialCondition::CacatRingan->level(), MaterialCondition::Baik->level());
    }

    public function test_admin_tidak_bisa_registrasi(): void
    {
        $this->assertNotContains(UserRole::Admin, UserRole::registrable());
        $this->assertSame(['provider', 'buyer'], array_map(fn (UserRole $r) => $r->value, UserRole::registrable()));
    }

    public function test_nilai_satuan_sesuai_keputusan(): void
    {
        $this->assertSame(['kg', 'meter', 'lembar'], Unit::values());
        $this->assertSame(['tipis', 'sedang', 'tebal'], Thickness::values());
        $this->assertSame(['sangat_baik', 'baik', 'cacat_ringan'], MaterialCondition::values());
    }
}
