<?php

namespace App\Http\Requests\Material;

use App\Enums\MaterialCondition;
use App\Enums\OfferStatus;
use App\Enums\Thickness;
use App\Enums\Unit;
use App\Models\MaterialOffer;
use App\Models\MaterialOfferImage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\Validator;

/**
 * Validasi tambah dan ubah penawaran material, termasuk foto.
 */
class MaterialOfferRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Otorisasi kepemilikan dilakukan controller lewat MaterialOfferPolicy.
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', Rule::exists('material_categories', 'id')],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'thickness' => ['required', Rule::enum(Thickness::class)],
            'length' => ['nullable', 'numeric', 'min:0.01', 'max:100000'],
            'width' => ['nullable', 'numeric', 'min:0.01', 'max:100000'],
            'quantity_available' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:99999999'],
            'unit' => ['required', Rule::enum(Unit::class)],
            'condition' => ['required', Rule::enum(MaterialCondition::class)],
            'color' => ['nullable', 'string', 'max:50'],
            'pattern' => ['nullable', 'string', 'max:50'],
            'price' => ['nullable', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999999'],
            'location' => ['required', 'string', 'max:100'],
            'status' => ['required', Rule::enum(OfferStatus::class)],
            'photos' => ['nullable', 'array', 'max:'.MaterialOfferImage::MAX_PER_OFFER],
            'photos.*' => [File::image()->types(MaterialOfferImage::ALLOWED_TYPES)->max(MaterialOfferImage::MAX_KB)],
        ];
    }

    /** Total foto lama + baru tidak boleh melebihi batas. */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                $offer = $this->route('offer');
                $existing = $offer instanceof MaterialOffer ? $offer->images()->count() : 0;
                $new = count($this->file('photos', []));

                if ($existing + $new > MaterialOfferImage::MAX_PER_OFFER) {
                    $validator->errors()->add('photos', 'Maksimal '.MaterialOfferImage::MAX_PER_OFFER." foto per penawaran. Sudah ada {$existing} foto.");
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Pilih kategori.',
            'category_id.exists' => 'Kategori tidak dikenal.',
            'title.required' => 'Nama material wajib diisi.',
            'thickness.required' => 'Pilih ketebalan.',
            'thickness.enum' => 'Ketebalan hanya tipis, sedang, atau tebal.',
            'quantity_available.required' => 'Jumlah stok wajib diisi.',
            'quantity_available.min' => 'Jumlah stok tidak boleh negatif.',
            'quantity_available.decimal' => 'Jumlah stok maksimal 2 angka di belakang koma.',
            'unit.required' => 'Pilih satuan.',
            'unit.enum' => 'Satuan hanya kg, meter, atau lembar.',
            'condition.required' => 'Pilih kondisi.',
            'condition.enum' => 'Kondisi hanya sangat baik, baik, atau cacat ringan.',
            'location.required' => 'Lokasi wajib diisi.',
            'photos.max' => 'Maksimal :max foto per penawaran.',
            'photos.*.image' => 'File harus berupa gambar.',
            'photos.*.mimes' => 'Foto harus berformat JPG, PNG, atau WebP.',
            'photos.*.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }

    /** @return list<UploadedFile> */
    public function photos(): array
    {
        return array_values($this->file('photos', []));
    }
}
