<?php

namespace App\Http\Requests\Material;

use App\DTOs\CatalogFilters;
use App\Enums\MaterialCondition;
use App\Enums\Thickness;
use App\Enums\Unit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CatalogFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'category_id' => ['nullable', 'integer'],
            'thickness' => ['nullable', Rule::enum(Thickness::class)],
            'min_condition' => ['nullable', Rule::enum(MaterialCondition::class)],
            'unit' => ['nullable', Rule::enum(Unit::class)],
            'location' => ['nullable', 'string', 'max:100'],
            'color' => ['nullable', 'string', 'max:50'],
            'min_quantity' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'sort' => ['nullable', Rule::in(CatalogFilters::SORTS)],
        ];
    }

    public function messages(): array
    {
        return [
            'unit.enum' => 'Satuan tidak dikenal.',
            'thickness.enum' => 'Ketebalan tidak dikenal.',
            'min_condition.enum' => 'Kondisi tidak dikenal.',
            'sort.in' => 'Urutan tidak dikenal.',
        ];
    }

    public function filters(): CatalogFilters
    {
        return CatalogFilters::fromArray($this->validated());
    }
}
