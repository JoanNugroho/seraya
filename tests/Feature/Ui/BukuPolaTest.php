<?php

namespace Tests\Feature\Ui;

use App\Models\MaterialCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BukuPolaTest extends TestCase
{
    use RefreshDatabase;

    public function test_pilihan_dari_sampel_dapat_diubah_tanpa_mewajibkan_kategori(): void
    {
        $jenis = MaterialCategory::factory()->create();
        $this->actingAs(User::factory()->buyer()->create())
            ->get(route('buyer.needs.create', ['unit' => 'meter', 'category_id' => $jenis->id]))
            ->assertOk()
            ->assertSee('name="unit" value="meter" required checked', false)
            ->assertSee('name="category_id" value="'.$jenis->id.'" checked', false)
            ->assertDontSee('name="category_required" value="1" checked', false);
    }

    public function test_koreksi_pengrajin_tetap_ada_setelah_validasi_gagal(): void
    {
        $this->actingAs(User::factory()->buyer()->create())
            ->withSession(['_old_input' => ['unit' => 'lembar', 'category_id' => null, 'pattern' => 'garis']])
            ->get(route('buyer.needs.create', ['unit' => 'kg', 'category_id' => MaterialCategory::factory()->create()->id]))
            ->assertOk()
            ->assertSee('name="unit" value="lembar" required checked', false)
            ->assertSee('name="category_id" value="" checked', false)
            ->assertSee('value="garis"', false);
    }
}
