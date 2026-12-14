<?php

namespace Tests\Feature\Ui;

use App\Enums\ReportStatus;
use App\Models\MaterialCategory;
use App\Models\MaterialOffer;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUiTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
    }

    public function test_dashboard_menonjolkan_laporan_terbuka(): void
    {
        Report::factory()->create();

        $this->actingAs($this->admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Laporan terbuka')
            ->assertSee('Tinjau laporan')
            ->assertSee('href="'.route('admin.reports.index').'"', false);
    }

    public function test_dashboard_menautkan_peran_ke_daftar_pengguna(): void
    {
        $this->actingAs($this->admin)->get(route('admin.dashboard'))
            ->assertSee('href="'.e(route('admin.users.index', ['role' => 'provider'])).'"', false)
            ->assertSee('href="'.e(route('admin.users.index', ['status' => 'inactive'])).'"', false);
    }

    public function test_kategori_dipakai_tanpa_tombol_hapus(): void
    {
        $dipakai = MaterialCategory::factory()->create(['name' => 'Kanvas']);
        MaterialOffer::factory()->create(['category_id' => $dipakai->id]);

        $this->actingAs($this->admin)->get(route('admin.categories.index'))
            ->assertSeeInOrder(['Kanvas', '1', 'Masih dipakai'])
            ->assertDontSee('action="'.route('admin.categories.destroy', $dipakai).'"', false);
    }

    public function test_kategori_kosong_bisa_dihapus_dengan_konfirmasi(): void
    {
        $kosong = MaterialCategory::factory()->create(['name' => 'Lurik']);

        $this->actingAs($this->admin)->get(route('admin.categories.index'))
            ->assertSeeInOrder(['action="'.route('admin.categories.destroy', $kosong).'"', 'data-konfirmasi='], false)
            ->assertDontSee('onsubmit=', false);
    }

    public function test_filter_pengguna_terbawa_ke_paginasi(): void
    {
        User::factory()->count(30)->sequence(fn ($s) => ['name' => 'Penjahit '.$s->index])->create();

        $this->actingAs($this->admin)->get(route('admin.users.index', ['q' => 'Penjahit']))
            ->assertOk()
            ->assertSee('value="Penjahit"', false)
            ->assertSee('q=Penjahit', false)
            ->assertSeeText('30 pengguna');
    }

    public function test_admin_tidak_bisa_menonaktifkan_diri(): void
    {
        $this->actingAs($this->admin)->get(route('admin.users.show', $this->admin))
            ->assertOk()
            ->assertDontSee('name="status"', false)
            ->assertSee('akunmu sendiri');
    }

    public function test_nonaktifkan_akun_memakai_konfirmasi(): void
    {
        $penyedia = User::factory()->provider()->create();

        $this->actingAs($this->admin)->get(route('admin.users.show', $penyedia))
            ->assertSeeInOrder(['data-konfirmasi=', 'name="status" value="inactive"', 'Nonaktifkan akun'], false)
            ->assertSee('Akun nonaktif tidak bisa login, dan penawarannya tidak tampil di katalog maupun matching.');
    }

    public function test_segmen_laporan_dan_form_tindak_lanjut(): void
    {
        $baru = Report::factory()->create();
        $selesai = Report::factory()->create(['status' => ReportStatus::Resolved]);

        $html = $this->actingAs($this->admin)->get(route('admin.reports.index'))->getContent();
        $this->assertMatchesRegularExpression('/aria-current="page"[^>]*>\s*Baru/', $html);

        $this->actingAs($this->admin)->get(route('admin.reports.show', $baru))
            ->assertSee('name="admin_note"', false)
            ->assertSee('name="deactivate_offer"', false)
            ->assertSee('formaction="'.route('admin.reports.dismiss', $baru).'"', false);

        $this->actingAs($this->admin)->get(route('admin.reports.show', $selesai))
            ->assertOk()
            ->assertDontSee('name="admin_note"', false);
    }
}
