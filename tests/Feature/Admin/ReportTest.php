<?php

namespace Tests\Feature\Admin;

use App\Enums\OfferStatus;
use App\Enums\ReportStatus;
use App\Models\MaterialOffer;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $buyer;

    private MaterialOffer $offer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
        $this->buyer = User::factory()->buyer()->create();
        $this->offer = MaterialOffer::factory()->create(['title' => 'Jeans meragukan']);
    }

    private function report(array $override = []): TestResponse
    {
        return $this->actingAs($this->buyer)->post(route('reports.store', $this->offer), array_merge([
            'reason' => 'Foto tidak sesuai',
            'description' => 'Fotonya kain katun, bukan jeans.',
        ], $override));
    }

    public function test_pengguna_melaporkan_penawaran(): void
    {
        $this->report()->assertRedirect(route('marketplace.show', $this->offer))->assertSessionHas('status');

        $report = Report::sole();
        $this->assertSame($this->buyer->id, $report->reporter_id);
        $this->assertSame($this->offer->id, $report->offer_id);
        $this->assertSame(ReportStatus::Open, $report->status);
    }

    public function test_detail_katalog_menampilkan_form_laporan(): void
    {
        $this->actingAs($this->buyer)->get(route('marketplace.show', $this->offer))
            ->assertOk()->assertSee('Laporkan penawaran ini')->assertSee('Foto tidak sesuai');
    }

    public function test_alasan_harus_dari_daftar(): void
    {
        $this->report(['reason' => 'Saya tidak suka'])->assertSessionHasErrors('reason');
        $this->assertSame(0, Report::count());
    }

    public function test_laporan_dobel_ditolak(): void
    {
        $this->report();
        $this->report()->assertSessionHasErrors('reason');
        $this->assertSame(1, Report::count());
    }

    public function test_pemilik_tidak_bisa_melaporkan_penawarannya_sendiri(): void
    {
        $this->actingAs($this->offer->provider)->post(route('reports.store', $this->offer), ['reason' => 'Lainnya'])
            ->assertForbidden();
        $this->assertSame(0, Report::count());
    }

    public function test_admin_melihat_daftar_dan_detail_laporan(): void
    {
        $this->report();
        $report = Report::sole();

        $this->actingAs($this->admin)->get(route('admin.reports.index'))->assertOk()->assertSee('Jeans meragukan');
        $this->actingAs($this->admin)->get(route('admin.reports.index', ['status' => 'resolved']))->assertOk()->assertDontSee('Jeans meragukan');
        $this->actingAs($this->admin)->get(route('admin.reports.show', $report))
            ->assertOk()->assertSee('Fotonya kain katun, bukan jeans.')->assertSee($this->buyer->name);
    }

    public function test_admin_menyelesaikan_laporan_dan_menonaktifkan_penawaran(): void
    {
        $this->report();
        $report = Report::sole();

        $this->actingAs($this->admin)->post(route('admin.reports.resolve', $report), [
            'admin_note' => 'Foto diganti penyedia', 'deactivate_offer' => '1',
        ])->assertRedirect(route('admin.reports.show', $report));

        $report->refresh();
        $this->assertSame(ReportStatus::Resolved, $report->status);
        $this->assertSame($this->admin->id, $report->reviewed_by);
        $this->assertNotNull($report->reviewed_at);
        $this->assertSame('Foto diganti penyedia', $report->admin_note);
        $this->assertSame(OfferStatus::Inactive, $this->offer->fresh()->status);
    }

    public function test_admin_menyelesaikan_tanpa_menonaktifkan(): void
    {
        $this->report();
        $report = Report::sole();

        $this->actingAs($this->admin)->post(route('admin.reports.resolve', $report), ['admin_note' => 'Sudah dikonfirmasi']);

        $this->assertSame(ReportStatus::Resolved, $report->fresh()->status);
        $this->assertSame(OfferStatus::Active, $this->offer->fresh()->status);
    }

    public function test_admin_mengabaikan_laporan(): void
    {
        $this->report();
        $report = Report::sole();

        $this->actingAs($this->admin)->post(route('admin.reports.dismiss', $report), ['admin_note' => 'Tidak terbukti']);

        $this->assertSame(ReportStatus::Dismissed, $report->fresh()->status);
        $this->assertSame(OfferStatus::Active, $this->offer->fresh()->status);
    }

    public function test_laporan_yang_sudah_ditutup_tidak_bisa_ditindaklanjuti_lagi(): void
    {
        $this->report();
        $report = Report::sole();
        $this->actingAs($this->admin)->post(route('admin.reports.dismiss', $report));

        $this->actingAs($this->admin)->post(route('admin.reports.resolve', $report), ['deactivate_offer' => '1'])
            ->assertSessionHasErrors('report');
        $this->assertSame(ReportStatus::Dismissed, $report->fresh()->status);
        $this->assertSame(OfferStatus::Active, $this->offer->fresh()->status);
    }

    public function test_setelah_ditutup_pengguna_boleh_melapor_lagi(): void
    {
        $this->report();
        $this->actingAs($this->admin)->post(route('admin.reports.dismiss', Report::sole()));

        $this->report()->assertSessionHasNoErrors();
        $this->assertSame(2, Report::count());
    }

    public function test_non_admin_tidak_bisa_menindaklanjuti(): void
    {
        $this->report();
        $report = Report::sole();

        $this->actingAs($this->buyer)->get(route('admin.reports.index'))->assertForbidden();
        $this->actingAs($this->offer->provider)->post(route('admin.reports.dismiss', $report))->assertForbidden();
        $this->assertSame(ReportStatus::Open, $report->fresh()->status);
    }
}
