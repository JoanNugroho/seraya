<?php

namespace Tests\Feature\Admin;

use App\Enums\ProcurementStatus;
use App\Models\MaterialNeed;
use App\Models\MaterialOffer;
use App\Models\ProcurementRequest;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_ringkasan_dihitung_dari_database(): void
    {
        $admin = User::factory()->admin()->create();
        MaterialOffer::factory()->count(3)->create();      // + 3 penyedia
        MaterialNeed::factory()->count(2)->create();       // + 2 pengrajin
        ProcurementRequest::factory()->create(['status' => ProcurementStatus::Accepted]); // + pengrajin & kebutuhan
        Report::factory()->create();                       // + pelapor (pengrajin) & penawaran

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $summary = $response->viewData('summary');
        $this->assertSame(4, $summary['penawaran_aktif']);
        $this->assertSame(3, $summary['kebutuhan_terbuka']);
        $this->assertSame(1, $summary['permintaan'][ProcurementStatus::Accepted->label()]);
        $this->assertSame(1, $summary['laporan_terbuka']);
        $this->assertSame(1, $summary['pengguna']['Administrator']);
        $response->assertSee('Laporan terbuka');
    }
}
