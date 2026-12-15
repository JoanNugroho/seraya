<?php

namespace Tests\Feature\Ui;

use App\Enums\ReportStatus;
use App\Models\MaterialOffer;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PanelKartuTest extends TestCase
{
    use RefreshDatabase;

    public function test_katalog_hanya_menyertakan_panel_hasil_filter(): void
    {
        $katun = MaterialOffer::factory()->create(['location' => 'Solo']);
        $linen = MaterialOffer::factory()->create(['location' => 'Bandung']);

        $this->actingAs(User::factory()->buyer()->create())
            ->get(route('marketplace.index', ['location' => 'Solo']))
            ->assertOk()
            ->assertSee('data-panel-kartu="kain-'.$katun->id.'"', false)
            ->assertSee('id="kain-'.$katun->id.'"', false)
            ->assertSee('href="'.route('marketplace.show', $katun).'"', false)
            ->assertDontSee('id="kain-'.$linen->id.'"', false)
            ->assertDontSee(route('provider.offers.edit', $katun));
    }

    public function test_panel_laporan_mengikuti_status_dan_total_semua_status_tetap_tersedia(): void
    {
        $baru = Report::factory()->create();
        $selesai = Report::factory()->create(['status' => ReportStatus::Resolved]);

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.reports.index'))
            ->assertOk()
            ->assertViewHas('counts', fn ($counts) => (int) $counts['open'] === 1 && (int) $counts['resolved'] === 1)
            ->assertSee('id="aduan-'.$baru->id.'"', false)
            ->assertDontSee('id="aduan-'.$selesai->id.'"', false);
    }

    public function test_panel_kategori_dan_pengguna_memiliki_tautan_langsung(): void
    {
        $admin = User::factory()->admin()->create();
        $penawaran = MaterialOffer::factory()->create();

        $this->actingAs($admin)->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee('id="jenis-'.$penawaran->category_id.'"', false)
            ->assertSee('href="'.route('admin.categories.edit', $penawaran->category_id).'"', false);

        $this->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('id="akun-'.$penawaran->provider_id.'"', false)
            ->assertSee('href="'.route('admin.users.show', $penawaran->provider_id).'"', false);
    }
}
