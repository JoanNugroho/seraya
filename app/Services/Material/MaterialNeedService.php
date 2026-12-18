<?php

namespace App\Services\Material;

use App\DTOs\NeedCriteria;
use App\Enums\NeedStatus;
use App\Models\MaterialCategory;
use App\Models\MaterialNeed;
use App\Models\User;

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
        $need->save();

        return $need;
    }

    /** @param  array<string, mixed>  $data */
    public function update(MaterialNeed $need, array $data): MaterialNeed
    {
        $this->fill($need, $data);
        if (isset($data['status'])) {
            $need->status = NeedStatus::from($data['status']);
        }
        $need->save();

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
