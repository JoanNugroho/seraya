<?php

namespace App\Services\Material;

use App\DTOs\NeedCriteria;
use App\Enums\NeedStatus;
use App\Models\MaterialCategory;
use App\Models\MaterialNeed;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Menulis kebutuhan material pengrajin. Atribut wajib/preferensi diterjemahkan
 * lewat NeedCriteria agar formatnya sama dengan yang dibaca mesin matching.
 */
class MaterialNeedService
{
    /** @param  array<string, mixed>  $data  data tervalidasi MaterialNeedRequest */
    public function create(User $buyer, array $data): MaterialNeed
    {
        $need = new MaterialNeed;
        $need->user_id = $buyer->id;
        $need->status = NeedStatus::Open;
        $this->fill($need, $data);
        $this->persist($need, $data);

        return $need;
    }

    /** @param  array<string, mixed>  $data */
    public function update(MaterialNeed $need, array $data): MaterialNeed
    {
        $this->fill($need, $data);
        if (isset($data['status'])) {
            $need->status = NeedStatus::from($data['status']);
        }
        $this->persist($need, $data);

        return $need;
    }

    /**
     * Menghapus kebutuhan. Jika sudah ada permintaan pengadaan, kebutuhan ditutup
     * agar riwayat permintaan tetap utuh.
     *
     * @return bool true jika dihapus, false jika hanya ditutup
     */
    public function delete(MaterialNeed $need): bool
    {
        if ($need->procurementRequests()->exists()) {
            $need->status = NeedStatus::Closed;
            $need->save();

            return false;
        }

        $need->delete(); // riwayat matching ikut terhapus (cascade)

        return true;
    }

    /** @param  array<string, mixed>  $data */
    private function persist(MaterialNeed $need, array $data): void
    {
        DB::transaction(function () use ($need, $data) {
            $need->save();
            $uploads = $data['photos'] ?? [];
            $slots = array_merge($data['remove_photos'] ?? [], array_keys($uploads));
            if ($slots) {
                DB::table('need_photos')->where('material_need_id', $need->id)->whereIn('slot', $slots)->delete();
            }
            foreach ($uploads as $slot => $file) {
                DB::table('need_photos')->insert([
                    'material_need_id' => $need->id,
                    'slot' => $slot,
                    'mime' => $file->getMimeType(),
                    'content' => base64_encode($file->get()),
                ]);
            }
        });
    }

    /** @param  array<string, mixed>  $data */
    private function fill(MaterialNeed $need, array $data): void
    {
        if (! empty($data['fabrics'])) {
            $catalog = MaterialCategory::all(['id', 'name'])->keyBy(fn ($row) => mb_strtolower($row->name));
            $choices = [];
            foreach ($data['fabrics'] as $name) {
                $category = $catalog->get(mb_strtolower($name));
                $choices[] = ['id' => $category?->id, 'name' => $category?->name ?? $name];
            }
            if (count($choices) === 1 && $choices[0]['id']) {
                $data['category_id'] = $choices[0]['id'];
            } else {
                $data['fabric_choices'] = $choices;
            }
        }
        $criteria = NeedCriteria::fromForm($data);
        [$required, $preferred] = $criteria->toJson();

        $need->fill([
            'title' => $data['title'],
            'required_quantity' => $data['required_quantity'],
            'unit' => $data['unit'],
            'category_id' => $criteria->categoryId,
            'required_attributes' => $required,
            'preferred_attributes' => $preferred,
        ]);
    }
}
