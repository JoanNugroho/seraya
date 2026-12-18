<?php

namespace App\Services\Production;

use App\DTOs\NeedCriteria;
use App\Enums\NeedStatus;
use App\Enums\ProductionPlanStatus;
use App\Enums\Unit;
use App\Models\MaterialCategory;
use App\Models\MaterialNeed;
use App\Models\ProductionPlan;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Menghitung kebutuhan material dari rencana produksi dan membuat kebutuhan darinya.
 * Satuan tidak dikonversi: total selalu dikelompokkan per satuan.
 */
class ProductionPlanService
{
    /**
     * Kebutuhan satu baris resep: target × pemakaian × (1 + cadangan/100),
     * dibulatkan ke atas ke 2 desimal.
     */
    public function lineQuantity(int $target, float|int|string $usagePerUnit, float|int|string $wastePercent): float
    {
        $raw = $target * (float) $usagePerUnit * (1 + (float) $wastePercent / 100);

        // round(…, 6) membuang sisa floating point (mis. 2200.0000000000005) sebelum dibulatkan ke atas.
        return ceil(round($raw * 100, 6)) / 100;
    }

    /**
     * Kebutuhan per baris resep.
     *
     * @return list<array{material: string, category: ?string, unit: string, usage_per_unit: float, waste_percent: float, total_quantity: float, need_id: ?int}>
     */
    public function requirements(ProductionPlan $plan): array
    {
        $recipe = $plan->material_recipe ?? [];

        $categories = MaterialCategory::whereIn('id', array_filter(array_column($recipe, 'category_id')))
            ->pluck('name', 'id');
        // need_id yang kebutuhannya sudah dihapus dianggap belum dibuat.
        $needIds = MaterialNeed::where('production_plan_id', $plan->id)
            ->whereIn('id', array_filter(array_column($recipe, 'need_id')))
            ->pluck('id')->all();

        return array_map(fn (array $row) => [
            'material' => $row['material'],
            'category' => $categories[$row['category_id'] ?? null] ?? null,
            'unit' => $row['unit'],
            'usage_per_unit' => (float) $row['usage_per_unit'],
            'waste_percent' => (float) ($row['waste_percent'] ?? 0),
            'total_quantity' => $this->lineQuantity($plan->target_quantity, $row['usage_per_unit'], $row['waste_percent'] ?? 0),
            'need_id' => in_array($row['need_id'] ?? null, $needIds, true) ? $row['need_id'] : null,
        ], array_values($recipe));
    }

    /**
     * Total per satuan (tanpa konversi).
     *
     * @param  list<array{unit: string, total_quantity: float}>  $requirements
     * @return array<string, float>
     */
    public function totalsPerUnit(array $requirements): array
    {
        $totals = [];
        foreach ($requirements as $row) {
            $totals[$row['unit']] = round(($totals[$row['unit']] ?? 0) + $row['total_quantity'], 2);
        }

        return $totals;
    }

    /** @param  array<string, mixed>  $data  data tervalidasi ProductionPlanRequest */
    public function create(User $buyer, array $data): ProductionPlan
    {
        $plan = new ProductionPlan($this->attributes($data));
        $plan->user_id = $buyer->id;
        $plan->status = ProductionPlanStatus::Draft;
        $plan->save();

        return $plan;
    }

    /**
     * Mengubah rencana. Kebutuhan yang sudah dibuat tidak berubah; baris resep hanya
     * tetap tertaut ke kebutuhannya bila berada di urutan yang sama dengan material yang sama.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(ProductionPlan $plan, array $data): ProductionPlan
    {
        $attributes = $this->attributes($data);
        $attributes['material_recipe'] = $this->keepNeedIds($plan->material_recipe ?? [], $attributes['material_recipe']);
        $plan->update($attributes);

        return $plan;
    }

    /**
     * @param  list<array<string, mixed>>  $old
     * @param  list<array<string, mixed>>  $new
     * @return list<array<string, mixed>>
     */
    public function keepNeedIds(array $old, array $new): array
    {
        foreach ($new as $i => $row) {
            $needId = $old[$i]['need_id'] ?? null;
            if ($needId !== null && ($old[$i]['material'] ?? null) === $row['material']) {
                $new[$i]['need_id'] = $needId;
            }
        }

        return $new;
    }

    /**
     * Membuat kebutuhan dari satu baris resep. Mengembalikan null bila baris itu
     * sudah pernah dijadikan kebutuhan.
     */
    public function createNeed(ProductionPlan $plan, int $index): ?MaterialNeed
    {
        return DB::transaction(function () use ($plan, $index) {
            // Kunci rencana supaya klik ganda tidak membuat dua kebutuhan.
            $plan = ProductionPlan::whereKey($plan->id)->lockForUpdate()->firstOrFail();
            $recipe = $plan->material_recipe;
            $row = $recipe[$index];

            if ($this->requirements($plan)[$index]['need_id'] !== null) {
                return null;
            }

            $need = new MaterialNeed;
            $need->user_id = $plan->user_id;
            $need->production_plan_id = $plan->id;
            $need->status = NeedStatus::Open;
            $need->title = mb_substr($plan->product_name.' – '.$row['material'], 0, 150);
            $need->category_id = MaterialCategory::whereKey($row['category_id'] ?? null)->value('id');
            $need->required_quantity = $this->lineQuantity($plan->target_quantity, $row['usage_per_unit'], $row['waste_percent'] ?? 0);
            $need->unit = Unit::from($row['unit']);
            // Jenis kain dari resep dicatat sebagai syarat wajib, supaya paket tidak mencampur jenis kain lain.
            // Pengrajin tetap bisa mengubahnya menjadi preferensi di formulir ubah kebutuhan.
            [$need->required_attributes, $need->preferred_attributes] = NeedCriteria::fromForm([
                'category_id' => $need->category_id,
                'category_required' => $need->category_id !== null,
            ])->toJson();
            $need->save();

            $recipe[$index]['need_id'] = $need->id;
            $plan->material_recipe = $recipe;
            if ($plan->status === ProductionPlanStatus::Draft) {
                $plan->status = ProductionPlanStatus::Active;
            }
            $plan->save();

            return $need;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array{product_name: string, target_quantity: int, note: ?string, material_recipe: list<array<string, mixed>>}
     */
    private function attributes(array $data): array
    {
        return [
            'product_name' => $data['product_name'],
            'target_quantity' => (int) $data['target_quantity'],
            'note' => $data['note'] ?? null,
            'material_recipe' => array_map(fn (array $row) => [
                'material' => $row['material'],
                'category_id' => ($row['category_id'] ?? null) !== null ? (int) $row['category_id'] : null,
                'usage_per_unit' => (float) $row['usage_per_unit'],
                'unit' => $row['unit'],
                'waste_percent' => (float) ($row['waste_percent'] ?? 0),
            ], array_values($data['recipe'])),
        ];
    }
}
