<?php

namespace App\Services\Material;

use App\Enums\OfferStatus;
use App\Models\MatchBundleItem;
use App\Models\MaterialOffer;
use App\Models\MaterialOfferImage;
use App\Models\ProcurementRequestItem;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Menulis penawaran material milik penyedia beserta fotonya.
 */
class MaterialOfferService
{
    public const DISK = 'public';

    /**
     * @param  array<string, mixed>  $data  data tervalidasi (termasuk 'status')
     * @param  list<UploadedFile>  $photos
     */
    public function create(User $provider, array $data, array $photos = []): MaterialOffer
    {
        return DB::transaction(function () use ($provider, $data, $photos) {
            $offer = new MaterialOffer($this->normalize($data));
            $offer->provider_id = $provider->id;
            $offer->status = $data['status'] ?? OfferStatus::Active;
            $offer->save();

            $this->storePhotos($offer, $photos);

            return $offer;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  list<UploadedFile>  $photos
     */
    public function update(MaterialOffer $offer, array $data, array $photos = []): MaterialOffer
    {
        return DB::transaction(function () use ($offer, $data, $photos) {
            $offer->fill($this->normalize($data));
            if (isset($data['status'])) {
                $offer->status = $data['status'];
            }
            $offer->save();

            $this->storePhotos($offer, $photos);

            return $offer;
        });
    }

    /**
     * Menghapus permanen jika penawaran belum pernah dipakai paket atau permintaan.
     * Jika sudah dipakai, penawaran dinonaktifkan agar riwayat tetap utuh.
     *
     * @return bool true jika dihapus, false jika hanya dinonaktifkan
     */
    public function delete(MaterialOffer $offer): bool
    {
        $sudahDipakai = MatchBundleItem::where('offer_id', $offer->id)->exists()
            || ProcurementRequestItem::where('offer_id', $offer->id)->exists();

        if ($sudahDipakai) {
            $offer->status = OfferStatus::Inactive;
            $offer->save();

            return false;
        }

        $paths = $offer->images()->whereNotNull('file_path')->pluck('file_path')->all();
        $offer->delete(); // foto & laporan ikut terhapus lewat cascade
        Storage::disk(self::DISK)->delete($paths);

        return true;
    }

    public function deleteImage(MaterialOfferImage $image): void
    {
        if ($image->file_path !== null) {
            Storage::disk(self::DISK)->delete($image->file_path);
        }
        $image->delete();
    }

    /**
     * Foto disimpan di database, bukan disk public: di Vercel disk hanya /tmp
     * sementara, jadi file unggahan hilang dan URL /storage/... tidak tersaji.
     *
     * @param  list<UploadedFile>  $photos
     */
    private function storePhotos(MaterialOffer $offer, array $photos): void
    {
        foreach ($photos as $photo) {
            $offer->images()->create([
                'mime' => $photo->getMimeType(),
                'content' => base64_encode($photo->get()),
            ]);
        }
    }

    /**
     * Warna dan pola disimpan huruf kecil supaya aturan "warna seragam" di matching
     * tidak tertipu perbedaan penulisan ("Biru" vs "biru ").
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function normalize(array $data): array
    {
        foreach (['color', 'pattern'] as $key) {
            if (array_key_exists($key, $data)) {
                $value = is_string($data[$key]) ? mb_strtolower(trim($data[$key])) : null;
                $data[$key] = $value === '' ? null : $value;
            }
        }

        unset($data['status'], $data['photos']);

        return $data;
    }
}
