<?php

namespace Tests\Feature\Ui;

use App\Enums\NeedStatus;
use App\Models\MaterialNeed;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengrajinUiTest extends TestCase
{
    use RefreshDatabase;

    private User $buyer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->buyer = User::factory()->buyer()->create();
    }

    public function test_dashboard_kosong_mengajak_buat_kebutuhan(): void
    {
        $this->actingAs($this->buyer)->get(route('buyer.dashboard'))
            ->assertOk()
            ->assertSee('Tulis kebutuhan material pertamamu')
            ->assertSee('href="'.route('buyer.needs.create').'"', false);
    }

    public function test_dashboard_menautkan_ringkasan(): void
    {
        $this->actingAs($this->buyer)->get(route('buyer.dashboard'))
            ->assertSee('href="'.route('buyer.needs.index').'"', false)
            ->assertSee('href="'.route('buyer.procurement.index').'"', false)
            ->assertSee('Pilih kebutuhan untuk melihat kain yang cocok');
        // Penjelasan "berbasis aturan" ada di halaman hasil matching (lihat MatchingUiTest).
    }

    public function test_form_punya_sakelar_wajib(): void
    {
        $response = $this->actingAs($this->buyer)->get(route('buyer.needs.create'))->assertOk()->assertSee('role="switch"', false);

        foreach (['category', 'thickness', 'dimension', 'condition', 'color', 'pattern'] as $atribut) {
            $response->assertSee('name="'.$atribut.'_required"', false);
        }
    }

    public function test_sakelar_wajib_mengikuti_old_input(): void
    {
        $this->actingAs($this->buyer)
            ->withSession(['_old_input' => ['color' => 'biru', 'color_required' => '1']])
            ->get(route('buyer.needs.create'))
            ->assertSee('name="color_required" value="1" checked', false)
            ->assertDontSee('name="pattern_required" value="1" checked', false);
    }

    public function test_form_bertahap(): void
    {
        $this->actingAs($this->buyer)->get(route('buyer.needs.create'))
            ->assertSeeInOrder(['Apa yang kamu butuhkan?', 'Spesifikasi', 'Kalau digabung dari beberapa penyedia']);
    }

    public function test_kebutuhan_ditutup_tanpa_tombol_matching(): void
    {
        $need = MaterialNeed::factory()->for($this->buyer, 'user')->create(['status' => NeedStatus::Closed]);

        $this->actingAs($this->buyer)->get(route('buyer.needs.show', $need))
            ->assertOk()
            ->assertDontSee('Jalankan Collective Fabric Matching')
            ->assertSee('hanya bisa dijalankan');
    }

    public function test_hapus_kebutuhan_memakai_konfirmasi(): void
    {
        $need = MaterialNeed::factory()->for($this->buyer, 'user')->create();

        $this->actingAs($this->buyer)->get(route('buyer.needs.show', $need))
            ->assertSee('data-konfirmasi=', false)
            ->assertSee('ditutup');
    }
}
