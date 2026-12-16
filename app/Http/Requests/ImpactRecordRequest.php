<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Isian konfirmasi dampak. Batas terhadap jumlah yang diminta diperiksa ImpactService.
 */
class ImpactRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('recordImpact', $this->route('item')) ?? false;
    }

    protected function prepareForValidation(): void
    {
        // Kolom dimanfaatkan boleh dikosongkan: berarti belum ada yang dimanfaatkan.
        if ($this->input('quantity_reused') === null || $this->input('quantity_reused') === '') {
            $this->merge(['quantity_reused' => 0]);
        }
    }

    public function rules(): array
    {
        return [
            'quantity_received' => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
            'quantity_reused' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'note' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'quantity_received.required' => 'Jumlah diterima wajib diisi.',
            'quantity_received.numeric' => 'Jumlah diterima harus berupa angka.',
            'quantity_received.gt' => 'Jumlah diterima harus lebih dari 0.',
            'quantity_received.max' => 'Jumlah diterima terlalu besar.',
            'quantity_reused.numeric' => 'Jumlah dimanfaatkan harus berupa angka.',
            'quantity_reused.min' => 'Jumlah dimanfaatkan tidak boleh negatif.',
            'quantity_reused.max' => 'Jumlah dimanfaatkan terlalu besar.',
            'note.max' => 'Catatan maksimal :max karakter.',
        ];
    }
}
