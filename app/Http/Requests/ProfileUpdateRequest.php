<?php

namespace App\Http\Requests;

use App\Support\NomorWhatsApp;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Hanya nama, telepon, dan lokasi. Email dan peran tidak bisa diubah di sini.
 */
class ProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        if (! $this->user()?->isAdmin()) {
            $this->merge(['phone' => NomorWhatsApp::normalisasi($this->input('phone'))]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'phone' => $this->user()->isAdmin() ? ['nullable', 'string', 'max:20'] : NomorWhatsApp::aturan(),
            'location' => ['required', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            ...NomorWhatsApp::pesan(),
            'name.required' => 'Nama wajib diisi.',
            'location.required' => 'Lokasi wajib diisi.',
        ];
    }
}
