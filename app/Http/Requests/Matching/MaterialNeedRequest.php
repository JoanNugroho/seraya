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

    protected function prepareForValidation(): void
    {
        if (is_array($this->input('fabrics'))) {
            $this->merge(['fabrics' => array_map(
                fn ($name) => is_string($name) ? preg_replace('/\s+/u', ' ', trim($name)) : $name,
                $this->input('fabrics')
            )]);
        }
    }

    public function rules(): array
    {
        $dimension = ['nullable', 'numeric', 'min:0.01', 'max:100000'];

        $names = $this->input('fabrics');
        $hasNames = is_array($names) && count($names) > 0;

        return [
            'photos' => ['sometimes', 'array:0,1,2', 'max:3'],
            'photos.*' => ['bail', 'required', 'file', 'max:2048', 'mimetypes:image/jpeg,image/png,image/webp', 'dimensions:max_width=12000,max_height=12000'],
            'remove_photos' => ['sometimes', 'array', 'max:3'],
            'remove_photos.*' => ['integer', Rule::in([0, 1, 2])],
            'fabric_mode' => ['nullable', Rule::in(['free', 'single', 'mix'])],
            'fabrics' => ['sometimes', 'array', 'list', 'max:30'],
            'fabrics.*' => ['required', 'string', 'max:100', 'distinct:ignore_case', 'regex:/[\pL\pN]/u'],
            'title' => ['required', 'string', 'max:150'],
            'required_quantity' => ['required', 'numeric', 'decimal:0,2', 'gt:0', 'max:99999999'],
            'unit' => ['required', Rule::enum(Unit::class)],

            'category_id' => ['nullable', 'integer', Rule::exists('material_categories', 'id'), Rule::when(! $hasNames, 'required_if_accepted:category_required')],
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
                $names = $this->input('fabrics', []);
                $count = is_array($names) ? count($names) : 0;
                $id = $this->filled('category_id');
                $mode = $this->input('fabric_mode');
                if (($id && $count) || ($mode === 'free' && ($id || $count))
                    || ($mode === 'single' && ! $id && $count !== 1)
                    || ($mode === 'mix' && $count < 2)) {
                    $validator->errors()->add('fabrics', 'Pilih satu kain untuk Satu jenis atau minimal dua untuk Campur kain.');
                }
                if ($count > 1 && $this->boolean('category_required') && is_numeric($this->required_quantity)
                    && round($this->required_quantity * 100) < $count) {
                    $validator->errors()->add('required_quantity', 'Sediakan minimal 0,01 satuan untuk setiap jenis wajib.');
                }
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
            'fabrics.*.distinct' => 'Setiap jenis kain hanya boleh dipilih sekali.',
            'fabrics.*.regex' => 'Isi nama kain yang valid.',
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
