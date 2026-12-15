<?php

namespace Tests\Feature\Ui;

use App\Enums\NeedStatus;
use App\Models\MaterialCategory;
use App\Models\MaterialNeed;
use App\Models\MaterialOffer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_grafik_tujuh_hari_dan_peringkat_kategori(): void
    {
        $this->freezeTime();
        $category = MaterialCategory::factory()->create();
        MaterialNeed::factory()->create(['created_at' => today()->subDays(6), 'category_id' => $category->id]);
        MaterialNeed::factory()->create(['created_at' => today()->subDays(7), 'category_id' => $category->id, 'status' => NeedStatus::Closed]);
        MaterialNeed::factory()->create();

        $response = $this->actingAs(User::factory()->admin()->create())->get(route('admin.dashboard'))->assertOk();
        $this->assertSame([1, 0, 0, 0, 0, 0, 1], array_column($response->viewData('weekly'), 'count'));
        $first = $response->viewData('categories')->first();
        $this->assertTrue($first->is($category));
        $this->assertEquals(1, $first->open_count);
        $this->assertEquals(2, $first->needs_count);
    }

    public function test_hanya_kebutuhan_pengrajin_sendiri_yang_dihitung(): void
    {
        $buyer = User::factory()->buyer()->create();
        MaterialNeed::factory()->create(['user_id' => $buyer->id]);
        MaterialNeed::factory()->create(['title' => 'Kebutuhan milik pengrajin lain']);
        $this->actingAs($buyer)->get(route('buyer.dashboard'))->assertOk()
            ->assertViewHas('jumlahKebutuhan', 1)->assertViewHas('open', 1)
            ->assertDontSee('Kebutuhan milik pengrajin lain');
    }

    public function test_galeri_penyedia_dibatasi_per_akun_dan_per_halaman(): void
    {
        $provider = User::factory()->provider()->create();
        MaterialOffer::factory()->count(5)->create(['provider_id' => $provider->id]);
        MaterialOffer::factory()->create(['title' => 'Kain milik penyedia lain']);

        foreach ([1 => 4, 2 => 1] as $page => $count) {
            $this->actingAs($provider)->get(route('provider.dashboard', ['bahan' => $page]))->assertOk()
                ->assertViewHas('jumlahPenawaran', 5)
                ->assertViewHas('materials', fn ($materials) => $materials->count() === $count)
                ->assertDontSee('Kain milik penyedia lain');
        }
    }
}
