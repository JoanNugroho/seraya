<?php

namespace App\Http\Requests;

use App\Enums\Unit;
use App\Models\ProductionPlan;
use App\Services\Production\ProductionPlanService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Validasi rencana produksi. Baris resep yang seluruh isiannya kosong diabaikan
 * (formulir selalu menampilkan beberapa baris kosong), indeks baris dipertahankan
 * supaya pesan galat tetap menunjuk baris yang benar.
 */
class ProductionPlanRequest extends FormRequest
{
    /** Batas kolom required_quantity pada kebutuhan material (decimal 12,2). */
    private const MAX_LINE_QUANTITY = 99999999.99;

    public function authorize(): bool
    {
        // Kepemilikan diperiksa controller lewat ProductionPlanPolicy.
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $recipe = $this->input('recipe');
        if (! is_array($recipe)) {
            return;
        }

        $this->merge(['recipe' => array_filter($recipe, function ($row) {
            return ! is_array($row) || collect($row)->contains(fn ($v) => is_string($v) ? trim($v) !== '' : $v !== null);
        })]);
    }

    public function rules(): array
    {
        return [
            'product_name' => ['required', 'string', 'max:150'],
            'target_quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'note' => ['nullable', 'string', 'max:1000'],

            'recipe' => ['required', 'array', 'min:1', 'max:'.ProductionPlan::MAX_RECIPE_ROWS],
            'recipe.*' => ['array'],
            'recipe.*.material' => ['required', 'string', 'max:100'],
            'recipe.*.category_id' => ['nullable', 'integer', Rule::exists('material_categories', 'id')],
            'recipe.*.usage_per_unit' => ['required', 'numeric', 'gt:0', 'max:100000'],
            'recipe.*.unit' => ['required', Rule::enum(Unit::class)],
            'recipe.*.waste_percent' => ['nullable', 'numeric', 'between:0,100'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }
                $service = new ProductionPlanService;
                foreach ($this->input('recipe') as $i => $row) {
                    $total = $service->lineQuantity((int) $this->input('target_quantity'), $row['usage_per_unit'], $row['waste_percent'] ?? 0);
                    if ($total > self::MAX_LINE_QUANTITY) {
                        $validator->errors()->add("recipe.$i.usage_per_unit", 'Hasil hitungan terlalu besar. Kurangi target atau pemakaian.');
                    }
                }
            },
        ];
    }

    public function attributes(): array
    {
        return [
            'recipe.*.material' => 'nama material',
            'recipe.*.usage_per_unit' => 'pemakaian per produk',
            'recipe.*.unit' => 'satuan',
            'recipe.*.waste_percent' => 'cadangan sisa potong',
        ];
    }

    public function messages(): array
    {
        return [
            'product_name.required' => 'Nama produk wajib diisi.',
            'target_quantity.required' => 'Target jumlah produk wajib diisi.',
            'target_quantity.integer' => 'Target jumlah produk harus bilangan bulat.',
            'target_quantity.min' => 'Target jumlah produk minimal 1.',
            'target_quantity.max' => 'Target jumlah produk maksimal 1.000.000.',
            'recipe.required' => 'Isi minimal satu baris material.',
            'recipe.min' => 'Isi minimal satu baris material.',
            'recipe.max' => 'Maksimal '.ProductionPlan::MAX_RECIPE_ROWS.' baris material.',
            'recipe.*.material.required' => 'Nama material wajib diisi.',
            'recipe.*.material.max' => 'Nama material maksimal 100 huruf.',
            'recipe.*.category_id.exists' => 'Jenis kain tidak dikenal.',
            'recipe.*.usage_per_unit.required' => 'Pemakaian per produk wajib diisi.',
            'recipe.*.usage_per_unit.numeric' => 'Pemakaian per produk harus berupa angka.',
            'recipe.*.usage_per_unit.gt' => 'Pemakaian per produk harus lebih dari 0.',
            'recipe.*.usage_per_unit.max' => 'Pemakaian per produk terlalu besar.',
            'recipe.*.unit.required' => 'Pilih satuan.',
            'recipe.*.unit.enum' => 'Satuan hanya kg, meter, atau lembar.',
            'recipe.*.waste_percent.numeric' => 'Cadangan sisa potong harus berupa angka.',
            'recipe.*.waste_percent.between' => 'Cadangan sisa potong antara 0 dan 100.',
        ];
    }
}
