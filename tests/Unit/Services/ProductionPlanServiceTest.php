<?php

namespace Tests\Unit\Services;

use App\Models\MaterialCategory;
use App\Models\MaterialNeed;
use App\Models\ProductionPlan;
use App\Services\Production\ProductionPlanService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductionPlanServiceTest extends TestCase
{
    use RefreshDatabase;

    private function row(array $o = []): array
    {
        return array_merge([
            'material' => 'Kain utama', 'category_id' => null, 'usage_per_unit' => 0.4,
            'unit' => 'meter', 'waste_percent' => 10,
        ], $o);
    }

    public function test_rumus_50_tas_x_0_4_meter_x_cadangan_10_persen_adalah_22(): void
    {
        $this->assertSame(22.0, (new ProductionPlanService)->lineQuantity(50, 0.4, 10));
    }

    public function test_pembulatan_selalu_ke_atas_dua_desimal(): void
    {
        $service = new ProductionPlanService;

        $this->assertSame(1.0, $service->lineQuantity(3, 0.333, 0)); // 0,999 menjadi 1,00
        $this->assertSame(0.34, $service->lineQuantity(1, 0.3301, 0));
        $this->assertSame(10.0, $service->lineQuantity(10, 1, 0));
    }

    public function test_requirements_menghitung_per_baris_dan_total_per_satuan(): void
    {
        $kategori = MaterialCategory::factory()->create(['name' => 'Jeans/Denim']);
        $plan = ProductionPlan::factory()->create([
            'target_quantity' => 50,
            'material_recipe' => [
                $this->row(['category_id' => $kategori->id]),
                $this->row(['material' => 'Furing', 'usage_per_unit' => 0.2, 'waste_percent' => 0]),
                $this->row(['material' => 'Isian', 'usage_per_unit' => 0.1, 'unit' => 'kg', 'waste_percent' => 0]),
            ],
        ]);
        $service = new ProductionPlanService;

        $rows = $service->requirements($plan);

        $this->assertSame(22.0, $rows[0]['total_quantity']);
        $this->assertSame('Jeans/Denim', $rows[0]['category']);
        $this->assertNull($rows[0]['need_id']);
        $this->assertSame(10.0, $rows[1]['total_quantity']);
        $this->assertSame(5.0, $rows[2]['total_quantity']);
        $this->assertEquals(['meter' => 32.0, 'kg' => 5.0], $service->totalsPerUnit($rows));
    }

    public function test_createNeed_menyimpan_need_id_dan_menolak_baris_yang_sama(): void
    {
        $plan = ProductionPlan::factory()->create(['material_recipe' => [$this->row()]]);
        $service = new ProductionPlanService;

        $need = $service->createNeed($plan, 0);

        $this->assertInstanceOf(MaterialNeed::class, $need);
        $this->assertSame($need->id, $plan->fresh()->material_recipe[0]['need_id']);
        $this->assertSame($need->id, $service->requirements($plan->fresh())[0]['need_id']);
        $this->assertNull($service->createNeed($plan->fresh(), 0));
        $this->assertSame(1, MaterialNeed::count());
    }

    public function test_createNeed_mencatat_jenis_kain_sebagai_syarat_wajib(): void
    {
        $kategori = \App\Models\MaterialCategory::factory()->create();
        $plan = ProductionPlan::factory()->create(['material_recipe' => [$this->row(['category_id' => $kategori->id])]]);

        $need = (new ProductionPlanService)->createNeed($plan, 0);
        $kriteria = \App\DTOs\NeedCriteria::fromJson($need->required_attributes, $need->preferred_attributes);

        $this->assertSame($kategori->id, $need->category_id);
        $this->assertSame($kategori->id, $need->required_attributes['category_id']);
        $this->assertSame($kategori->id, $kriteria->categoryId);
        $this->assertTrue($kriteria->categoryRequired);
    }

    public function test_createNeed_tanpa_jenis_kain_tidak_menambah_syarat(): void
    {
        $plan = ProductionPlan::factory()->create(['material_recipe' => [$this->row(['category_id' => null])]]);

        $need = (new ProductionPlanService)->createNeed($plan, 0);

        $this->assertNull($need->category_id);
        $this->assertArrayNotHasKey('category_id', $need->required_attributes ?? []);
    }

    public function test_need_id_basi_dianggap_belum_dibuat(): void
    {
        $plan = ProductionPlan::factory()->create(['material_recipe' => [$this->row(['need_id' => 9999])]]);
        $service = new ProductionPlanService;

        $this->assertNull($service->requirements($plan)[0]['need_id']);
        $this->assertNotNull($service->createNeed($plan, 0));
    }

    public function test_judul_kebutuhan_dipotong_150_karakter(): void
    {
        $plan = ProductionPlan::factory()->create([
            'product_name' => str_repeat('a', 150),
            'material_recipe' => [$this->row(['material' => str_repeat('b', 100)])],
        ]);

        $need = (new ProductionPlanService)->createNeed($plan, 0);

        $this->assertSame(150, mb_strlen($need->title));
    }

    public function test_ubah_resep_hanya_mempertahankan_need_id_di_indeks_dan_material_yang_sama(): void
    {
        $plan = ProductionPlan::factory()->create(['material_recipe' => [
            $this->row(['need_id' => 11]),
            $this->row(['material' => 'Furing', 'need_id' => 12]),
            $this->row(['material' => 'Resleting', 'need_id' => 13]),
        ]]);

        $baru = (new ProductionPlanService)->keepNeedIds($plan->material_recipe, [
            $this->row(['usage_per_unit' => 0.5]),          // sama: tetap
            $this->row(['material' => 'Furing Baru']),       // material berganti: lepas
            $this->row(['material' => 'Kain utama']),        // indeks beda: lepas
        ]);

        $this->assertSame(11, $baru[0]['need_id']);
        $this->assertArrayNotHasKey('need_id', $baru[1]);
        $this->assertArrayNotHasKey('need_id', $baru[2]);
    }
}
