<?php

namespace App\Http\Requests\Procurement;

use Illuminate\Foundation\Http\FormRequest;

class RespondItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return ['provider_note' => ['nullable', 'string', 'max:500']];
    }

    public function messages(): array
    {
        return ['provider_note.max' => 'Catatan maksimal :max karakter.'];
    }
}
