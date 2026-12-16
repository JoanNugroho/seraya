<?php

namespace Tests\Feature\Production;

use App\Enums\NeedStatus;
use App\Enums\ProductionPlanStatus;
use App\Models\MaterialCategory;
use App\Models\MaterialNeed;
use App\Models\ProductionPlan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductionPlanTest extends TestCase
{
    use RefreshDatabase;

    private function data(array $override = []): array
    {
        return array_merge([
            'product_name' => 'Tas selempang',
            'target_quantity' => 50,
            'note' => 'Pesanan bazar',
            'recipe' => [[
                'material' => 'Kain utama', 'category_id' => '', 'usage_per_unit' => '0.4',
                'unit' => 'meter', 'waste_percent' => '10',
            ]],
        ], $override);
    }

    public function test_pengrajin_membuat_rencana_valid(): void
    {
        $buyer = User::factory()->buyer()->create();
        $kategori = MaterialCategory::factory()->create();
        $data = $this->data();
        $data['recipe'][0]['category_id'] = (string) $kategori->id;
        $data['recipe'][] = ['material' => '', 'category_id' => '', 'usage_per_unit' => '', 'unit' => '', 'waste_percent' => ''];

        $this->actingAs($buyer)->post(route('buyer.plans.store'), $data)
            ->assertRedirect(route('buyer.plans.show', ProductionPlan::first()));

        $plan = ProductionPlan::sole();
        $this->assertSame($buyer->id, $plan->user_id);
        $this->assertSame(ProductionPlanStatus::Draft, $plan->status);
        $this->assertSame(50, $plan->target_quantity);
        $this->assertCount(1, $plan->material_recipe); // baris kosong diabaikan
        $this->assertSame($kategori->id, $plan->material_recipe[0]['category_id']);
        $this->assertSame(10.0, (float) $plan->material_recipe[0]['waste_percent']);
    }

    public function test_waste_kosong_menjadi_nol(): void
    {
        $buyer = User::factory()->buyer()->create();
        $data = $this->data();
        $data['recipe'][0]['waste_percent'] = '';

        $this->actingAs($buyer)->post(route('buyer.plans.store'), $data)->assertSessionHasNoErrors();

        $this->assertEquals(0, ProductionPlan::sole()->material_recipe[0]['waste_percent']);
    }

    /** @return array<string, array{0: callable(array): array, 1: string}> */
    public static function invalidProvider(): array
    {
        return [
            'target nol' => [fn ($d) => ['target_quantity' => 0] + $d, 'target_quantity'],
            'nama kosong' => [fn ($d) => ['product_name' => ''] + $d, 'product_name'],
            'resep kosong' => [fn ($d) => ['recipe' => []] + $d, 'recipe'],
            'resep hanya baris kosong' => [fn ($d) => ['recipe' => [['material' => '', 'usage_per_unit' => '', 'unit' => '']]] + $d, 'recipe'],
            'pemakaian nol' => [function ($d) { $d['recipe'][0]['usage_per_unit'] = '0'; return $d; }, 'recipe.0.usage_per_unit'],
            'pemakaian negatif' => [function ($d) { $d['recipe'][0]['usage_per_unit'] = '-1'; return $d; }, 'recipe.0.usage_per_unit'],
            'satuan tidak valid' => [function ($d) { $d['recipe'][0]['unit'] = 'liter'; return $d; }, 'recipe.0.unit'],
            'waste lebih dari 100' => [function ($d) { $d['recipe'][0]['waste_percent'] = '101'; return $d; }, 'recipe.0.waste_percent'],
            'waste negatif' => [function ($d) { $d['recipe'][0]['waste_percent'] = '-1'; return $d; }, 'recipe.0.waste_percent'],
            'kategori tidak ada' => [function ($d) { $d['recipe'][0]['category_id'] = '9999'; return $d; }, 'recipe.0.category_id'],
            'material kosong' => [function ($d) { $d['recipe'][0]['material'] = ''; return $d; }, 'recipe.0.material'],
            'material kepanjangan' => [function ($d) { $d['recipe'][0]['material'] = str_repeat('a', 101); return $d; }, 'recipe.0.material'],
            'lebih dari 10 baris' => [function ($d) { $d['recipe'] = array_fill(0, 11, $d['recipe'][0]); return $d; }, 'recipe'],
            'kebutuhan melebihi batas kolom' => [function ($d) { $d['target_quantity'] = 1000000; $d['recipe'][0]['usage_per_unit'] = '1000'; return $d; }, 'recipe.0.usage_per_unit'],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('invalidProvider')]
    public function test_validasi_menolak_data_salah(callable $mutate, string $errorKey): void
    {
        $buyer = User::factory()->buyer()->create();
        $payload = $mutate($this->data());
        // Baris kosong total tetap diabaikan, jadi baris "material kosong" memakai nilai lain yang terisi.

        $this->actingAs($buyer)->post(route('buyer.plans.store'), $payload)
            ->assertSessionHasErrors($errorKey);

        $this->assertSame(0, ProductionPlan::count());
    }

    public function test_pengrajin_lain_tidak_bisa_melihat_ubah_atau_hapus(): void
    {
        $pemilik = User::factory()->buyer()->create();
        $lain = User::factory()->buyer()->create();
        $plan = ProductionPlan::factory()->for($pemilik)->create();

        $this->actingAs($lain)->get(route('buyer.plans.show', $plan))->assertForbidden();
        $this->actingAs($lain)->get(route('buyer.plans.edit', $plan))->assertForbidden();
        $this->actingAs($lain)->put(route('buyer.plans.update', $plan), $this->data())->assertForbidden();
        $this->actingAs($lain)->delete(route('buyer.plans.destroy', $plan))->assertForbidden();
        $this->actingAs($lain)->post(route('buyer.plans.needs.store', [$plan, 0]))->assertForbidden();
        $this->assertSame(0, MaterialNeed::count());
        $this->assertModelExists($plan);
    }

    public function test_daftar_hanya_menampilkan_rencana_milik_sendiri(): void
    {
        $buyer = User::factory()->buyer()->create();
        ProductionPlan::factory()->for($buyer)->create(['product_name' => 'Tas milik saya']);
        ProductionPlan::factory()->create(['product_name' => 'Dompet orang lain']);

        $this->actingAs($buyer)->get(route('buyer.plans.index'))
            ->assertOk()->assertSee('Tas milik saya')->assertDontSee('Dompet orang lain');
    }

    public function test_penyedia_dan_tamu_ditolak_route(): void
    {
        $provider = User::factory()->provider()->create();
        $plan = ProductionPlan::factory()->create();

        $this->actingAs($provider)->get(route('buyer.plans.index'))->assertForbidden();
        $this->actingAs($provider)->post(route('buyer.plans.store'), $this->data())->assertForbidden();
        $this->actingAs($provider)->post(route('buyer.plans.needs.store', [$plan, 0]))->assertForbidden();
        auth()->logout();
        $this->get(route('buyer.plans.index'))->assertRedirect(route('login'));
    }

    public function test_halaman_rencana_menampilkan_rumus_dan_total(): void
    {
        $buyer = User::factory()->buyer()->create();
        $plan = ProductionPlan::factory()->for($buyer)->create(['target_quantity' => 50]);

        $this->actingAs($buyer)->get(route('buyer.plans.create'))->assertOk()->assertSee('Cadangan sisa potong (%)', false);
        $this->actingAs($buyer)->get(route('buyer.plans.edit', $plan))->assertOk()->assertSee('tidak mengubah kebutuhan');
        $this->actingAs($buyer)->get(route('buyer.plans.show', $plan))->assertOk()
            ->assertSee('50 produk × 0,4 meter × (1 + 10%) = 22 meter', false)->assertSee('0,4 meter')->assertSee('(1 + 10%)', false)
            ->assertSee('22 meter');
    }

    public function test_buat_kebutuhan_dari_baris(): void
    {
        $buyer = User::factory()->buyer()->create();
        $kategori = MaterialCategory::factory()->create();
        $plan = ProductionPlan::factory()->for($buyer)->create([
            'product_name' => 'Tas selempang', 'target_quantity' => 50,
            'material_recipe' => [[
                'material' => 'Kain utama', 'category_id' => $kategori->id, 'usage_per_unit' => 0.4,
                'unit' => 'meter', 'waste_percent' => 10,
            ]],
        ]);

        $this->actingAs($buyer)->post(route('buyer.plans.needs.store', [$plan, 0]))
            ->assertRedirect(route('buyer.needs.edit', MaterialNeed::first()))
            ->assertSessionHas('status');

        $need = MaterialNeed::sole();
        $this->assertSame($buyer->id, $need->user_id);
        $this->assertSame($plan->id, $need->production_plan_id);
        $this->assertSame('Tas selempang – Kain utama', $need->title);
        $this->assertSame($kategori->id, $need->category_id);
        $this->assertSame('22.00', $need->required_quantity);
        $this->assertSame('meter', $need->unit->value);
        $this->assertSame(NeedStatus::Open, $need->status);
        $this->assertSame(ProductionPlanStatus::Active, $plan->fresh()->status);
    }

    public function test_baris_yang_sama_tidak_bisa_dibuat_dua_kali(): void
    {
        $buyer = User::factory()->buyer()->create();
        $plan = ProductionPlan::factory()->for($buyer)->create();

        $this->actingAs($buyer)->post(route('buyer.plans.needs.store', [$plan, 0]));
        $this->actingAs($buyer)->post(route('buyer.plans.needs.store', [$plan, 0]))
            ->assertRedirect(route('buyer.plans.show', $plan))
            ->assertSessionHasErrors('baris');

        $this->assertSame(1, MaterialNeed::count());
    }

    public function test_indeks_baris_tidak_ada_menghasilkan_404(): void
    {
        $buyer = User::factory()->buyer()->create();
        $plan = ProductionPlan::factory()->for($buyer)->create();

        $this->actingAs($buyer)->post(route('buyer.plans.needs.store', [$plan, 5]))->assertNotFound();
    }

    public function test_hapus_rencana_tidak_menghapus_kebutuhan(): void
    {
        $buyer = User::factory()->buyer()->create();
        $plan = ProductionPlan::factory()->for($buyer)->create();
        $this->actingAs($buyer)->post(route('buyer.plans.needs.store', [$plan, 0]));

        $this->actingAs($buyer)->delete(route('buyer.plans.destroy', $plan))->assertRedirect(route('buyer.plans.index'));

        $this->assertModelMissing($plan);
        $need = MaterialNeed::sole();
        $this->assertNull($need->production_plan_id);
    }

    public function test_ubah_rencana_mempertahankan_need_id_hanya_untuk_baris_yang_sama_dan_tidak_mengubah_kebutuhan(): void
    {
        $buyer = User::factory()->buyer()->create();
        $plan = ProductionPlan::factory()->for($buyer)->create();
        $this->actingAs($buyer)->post(route('buyer.plans.needs.store', [$plan, 0]));
        $need = MaterialNeed::sole();

        $this->actingAs($buyer)->put(route('buyer.plans.update', $plan), $this->data(['target_quantity' => 100]))
            ->assertRedirect(route('buyer.plans.show', $plan));

        $plan->refresh();
        $this->assertSame(100, $plan->target_quantity);
        $this->assertSame($need->id, $plan->material_recipe[0]['need_id']);
        $this->assertSame('22.00', $need->fresh()->required_quantity);

        $data = $this->data();
        $data['recipe'][0]['material'] = 'Kain lain';
        $this->actingAs($buyer)->put(route('buyer.plans.update', $plan), $data);
        $this->assertArrayNotHasKey('need_id', $plan->fresh()->material_recipe[0]);
    }

    public function test_detail_kebutuhan_menautkan_ke_rencana(): void
    {
        $buyer = User::factory()->buyer()->create();
        $plan = ProductionPlan::factory()->for($buyer)->create(['product_name' => 'Tas selempang']);
        $this->actingAs($buyer)->post(route('buyer.plans.needs.store', [$plan, 0]));
        $need = MaterialNeed::sole();

        $this->actingAs($buyer)->get(route('buyer.needs.show', $need))
            ->assertOk()->assertSee('Dari rencana: Tas selempang')->assertSee(route('buyer.plans.show', $plan));

        $lain = MaterialNeed::factory()->for($buyer)->create();
        $this->actingAs($buyer)->get(route('buyer.needs.show', $lain))->assertDontSee('Dari rencana');
    }

    public function test_pemilik_menandai_rencana_berjalan_selesai(): void
    {
        $buyer = User::factory()->buyer()->create();
        $plan = ProductionPlan::factory()->for($buyer)->create(['status' => ProductionPlanStatus::Active]);

        $this->actingAs($buyer)->get(route('buyer.plans.show', $plan))->assertSee('Tandai selesai');
        $this->actingAs($buyer)->post(route('buyer.plans.complete', $plan))
            ->assertRedirect(route('buyer.plans.show', $plan))->assertSessionHas('status');

        $this->assertSame(ProductionPlanStatus::Done, $plan->fresh()->status);
    }

    public function test_pengrajin_lain_tidak_boleh_menandai_selesai(): void
    {
        $plan = ProductionPlan::factory()->for(User::factory()->buyer())->create(['status' => ProductionPlanStatus::Active]);

        $this->actingAs(User::factory()->buyer()->create())->post(route('buyer.plans.complete', $plan))->assertForbidden();

        $this->assertSame(ProductionPlanStatus::Active, $plan->fresh()->status);
    }

    public function test_rencana_draf_tidak_bisa_ditandai_selesai(): void
    {
        $buyer = User::factory()->buyer()->create();
        $plan = ProductionPlan::factory()->for($buyer)->create();

        $this->actingAs($buyer)->post(route('buyer.plans.complete', $plan))->assertSessionHasErrors('selesai');

        $this->assertSame(ProductionPlanStatus::Draft, $plan->fresh()->status);
    }
}
