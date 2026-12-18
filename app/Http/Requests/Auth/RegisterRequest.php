<?php

namespace App\Http\Requests\Auth;

use App\Enums\UserRole;
use App\Support\NomorWhatsApp;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'phone' => NomorWhatsApp::normalisasi($this->input('phone')),
            'email' => mb_strtolower(trim((string) $this->input('email'))),
            'name' => trim((string) $this->input('name')),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'confirmed', Password::defaults()],
            // Admin sengaja tidak ada di sini.
            'role' => ['required', Rule::in(array_map(fn (UserRole $r) => $r->value, UserRole::registrable()))],
            'phone' => NomorWhatsApp::aturan(),
            'location' => ['required', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            ...NomorWhatsApp::pesan(),
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email belum benar.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password.min' => 'Password minimal :min karakter.',
            'role.required' => 'Pilih peran akunmu.',
            'role.in' => 'Peran hanya bisa Penyedia atau Pengrajin.',
            'location.required' => 'Lokasi wajib diisi.',
        ];
    }
}
