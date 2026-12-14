<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tombol landing page tersambung ke halaman aplikasi (bukan lagi "#").
 */
class LandingLinksTest extends TestCase
{
    use RefreshDatabase;

    private function href(string $url): string
    {
        return 'href="'.e($url).'"';
    }

    public function test_tamu_melihat_tautan_masuk_daftar_dan_aksi_utama(): void
    {
        $response = $this->get(route('landing'))->assertOk();

        foreach ([
            route('login'),
            route('register'),
            route('marketplace.index'),
            route('register', ['peran' => 'provider']),
            route('register', ['peran' => 'buyer']),
        ] as $url) {
            $response->assertSee($this->href($url), false);
        }
        $response->assertDontSee($this->href(route('dashboard')), false);
    }

    public function test_pengguna_login_melihat_tombol_dashboard_bukan_masuk_daftar(): void
    {
        $this->actingAs(User::factory()->buyer()->create())
            ->get(route('landing'))
            ->assertOk()
            ->assertSee($this->href(route('dashboard')), false)
            ->assertDontSee($this->href(route('login')), false);
    }

    public function test_penyedia_login_diarahkan_langsung_ke_tambah_penawaran(): void
    {
        $this->actingAs(User::factory()->provider()->create())
            ->get(route('landing'))
            ->assertSee($this->href(route('provider.offers.create')), false);
    }

    public function test_tombol_aksi_utama_di_hero_dan_cta_tidak_lagi_kosong(): void
    {
        $html = $this->get(route('landing'))->getContent();

        foreach (['Cari material', 'Tawarkan stok kain', 'Daftar sebagai pengrajin', 'Daftar sebagai penyedia'] as $label) {
            $this->assertDoesNotMatchRegularExpression('/href="#"[^>]*>\s*'.preg_quote($label, '/').'/', $html, $label);
        }
    }

    public function test_halaman_daftar_memilih_peran_dari_tautan(): void
    {
        $this->get(route('register', ['peran' => 'provider']))
            ->assertOk()
            ->assertSee('value="provider" checked', false);

        $this->get(route('register', ['peran' => 'buyer']))
            ->assertSee('value="buyer" checked', false);
    }

    public function test_peran_admin_dari_tautan_diabaikan(): void
    {
        $this->get(route('register', ['peran' => 'admin']))
            ->assertOk()
            ->assertDontSee('value="provider" checked', false)
            ->assertDontSee('value="buyer" checked', false)
            ->assertDontSee('value="admin"', false);
    }

    public function test_tamu_yang_klik_cari_material_kembali_ke_katalog_setelah_login(): void
    {
        $user = User::factory()->buyer()->create();

        $this->get(route('marketplace.index'))->assertRedirect(route('login'));
        $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('marketplace.index'));
    }
}
