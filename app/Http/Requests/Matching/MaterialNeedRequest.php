<?php

namespace App\Http\Requests\Matching;

use App\Enums\MaterialCondition;
use App\Enums\NeedStatus;
use App\Enums\Thickness;
use App\Enums\Unit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Validasi kebutuhan material. Setiap atribut bisa ditandai wajib; tanda wajib
 * tanpa nilai ditolak supaya tidak ada syarat kosong.
 */
class MaterialNeedRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Kepemilikan diperiksa controller lewat MaterialNeedPolicy.
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $dimension = ['nullable', 'numeric', 'min:0.01', 'max:100000'];

        return [
            'title' => ['required', 'string', 'max:150'],
            'required_quantity' => ['required', 'numeric', 'decimal:0,2', 'gt:0', 'max:99999999'],
            'unit' => ['required', Rule::enum(Unit::class)],

            'category_id' => ['nullable', 'integer', Rule::exists('material_categories', 'id'), 'required_if_accepted:category_required'],
            'thickness' => ['nullable', Rule::enum(Thickness::class), 'required_if_accepted:thickness_required'],
            'length' => $dimension,
            'width' => $dimension,
            'condition' => ['nullable', Rule::enum(MaterialCondition::class), 'required_if_accepted:condition_required'],
            'color' => ['nullable', 'string', 'max:50', 'required_if_accepted:color_required'],
            'pattern' => ['nullable', 'string', 'max:50', 'required_if_accepted:pattern_required'],

            'category_required' => ['nullable', 'boolean'],
            'thickness_required' => ['nullable', 'boolean'],
            'dimension_required' => ['nullable', 'boolean'],
            'condition_required' => ['nullable', 'boolean'],
            'color_required' => ['nullable', 'boolean'],
            'pattern_required' => ['nullable', 'boolean'],
            'uniform_color' => ['nullable', 'boolean'],
            'uniform_pattern' => ['nullable', 'boolean'],

            // "fulfilled" hanya diisi sistem saat pengadaan diterima.
            'status' => ['nullable', Rule::in([NeedStatus::Open->value, NeedStatus::Closed->value])],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($this->boolean('dimension_required') && blank($this->input('length')) && blank($this->input('width'))) {
                    $validator->errors()->add('length', 'Isi panjang atau lebar jika dimensi wajib.');
                }
            },
        ];
    }

    public function messages(): array
    {
        $wajib = 'Isi nilainya jika atribut ini ditandai wajib.';

        return [
            'title.required' => 'Nama kebutuhan wajib diisi.',
            'required_quantity.required' => 'Jumlah wajib diisi.',
            'required_quantity.gt' => 'Jumlah harus lebih dari 0.',
            'required_quantity.decimal' => 'Jumlah maksimal 2 angka di belakang koma.',
            'unit.required' => 'Pilih satuan.',
            'unit.enum' => 'Satuan hanya kg, meter, atau lembar.',
            'category_id.exists' => 'Kategori tidak dikenal.',
            'thickness.enum' => 'Ketebalan hanya tipis, sedang, atau tebal.',
            'condition.enum' => 'Kondisi hanya sangat baik, baik, atau cacat ringan.',
            'category_id.required_if_accepted' => $wajib,
            'thickness.required_if_accepted' => $wajib,
            'condition.required_if_accepted' => $wajib,
            'color.required_if_accepted' => $wajib,
            'pattern.required_if_accepted' => $wajib,
            'status.in' => 'Status hanya bisa Terbuka atau Ditutup.',
        ];
    }
}
