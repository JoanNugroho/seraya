<?php

namespace Tests\Feature\Ui;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Tampilan untuk pengguna lanjut usia: huruf besar (dasar text-lg di body), menu berikon, menu bawah di ponsel.
 */
class TampilanLansiaTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_aplikasi_memakai_skala_huruf_besar(): void
    {
        // Kelas skala-besar dihapus pada redesign (81eb63e); skala besar kini dasar body di app.css.
        $css = file_get_contents(resource_path('css/app.css'));
        $this->assertMatchesRegularExpression('/body\s*\{[^}]*\btext-lg\b/', $css);

        $this->get(route('login'))->assertOk()->assertSee('<body', false);

        $this->actingAs(User::factory()->buyer()->create())
            ->get(route('buyer.dashboard'))
            ->assertOk()
            ->assertSee('data-peran="buyer"', false);
    }

    /** @return array<string, array{string, string, string}> */
    public static function peranDanMenu(): array
    {
        return [
            'admin' => ['admin', 'admin.dashboard', 'admin.users.index'],
            'penyedia' => ['provider', 'provider.dashboard', 'provider.offers.index'],
            'pengrajin' => ['buyer', 'buyer.dashboard', 'buyer.needs.index'],
        ];
    }

    #[DataProvider('peranDanMenu')]
    public function test_menu_ada_di_pita_desktop_dan_bar_bawah_ponsel(string $role, string $dashboard, string $menu): void
    {
        $response = $this->actingAs(User::factory()->{$role}()->create())->get(route($dashboard))->assertOk();

        $response->assertSee('aria-label="Menu aplikasi"', false)
            ->assertSee('aria-label="Menu bawah"', false);

        // Tautan yang sama dipakai dua kali: pita desktop dan bar bawah.
        $this->assertGreaterThanOrEqual(2, substr_count($response->getContent(), 'href="'.route($menu).'"'));
    }

    public function test_tamu_tidak_mendapat_menu_aplikasi(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertDontSee('aria-label="Menu bawah"', false)
            ->assertDontSee('aria-label="Menu aplikasi"', false);
    }

    public function test_profil_terhubung_dari_header_dengan_label_yang_jelas(): void
    {
        $user = User::factory()->buyer()->create(['name' => 'Bu Sri Wahyuni']);

        $this->actingAs($user)->get(route('buyer.dashboard'))
            ->assertOk()
            ->assertSee('aria-label="Profil Bu Sri Wahyuni, Pengrajin"', false)
            ->assertSee('href="'.route('profile.edit').'"', false);
    }

    public function test_ikon_hanya_hiasan(): void
    {
        $this->blade('<x-ikon nama="home" ukuran="size-8" />')
            ->assertSee('aria-hidden="true"', false)
            ->assertSee('size-8', false);
    }

    public function test_ubin_akun_nonaktif_menyala_hanya_bila_ada_akun_nonaktif(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('border-merah! bg-red-50!', false);

        User::factory()->provider()->inactive()->create();

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('border-merah! bg-red-50!', false);
    }

    public function test_dashboard_admin_menampilkan_angka_dengan_huruf_sans(): void
    {
        // Angka memakai huruf sans tebal: pada huruf serif "1" terbaca seperti "I" dan "0" seperti "o".
        $html = $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('font-sans font-extrabold', $html);
        $this->assertStringNotContainsString('font-serif text-[clamp', $html);
    }
}
