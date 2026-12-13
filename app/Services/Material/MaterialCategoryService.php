<?php

namespace App\Services\Material;

use App\Models\MaterialCategory;

/**
 * Kelola kategori material oleh admin. Kategori yang sudah dipakai tidak dihapus
 * agar penawaran, kebutuhan, dan riwayat matching tetap utuh.
 */
class MaterialCategoryService
{
    /** @param  array{name: string, description?: ?string}  $data */
    public function save(MaterialCategory $category, array $data): MaterialCategory
    {
        $category->fill([
            'name' => trim($data['name']),
            'description' => $data['description'] ?? null,
        ])->save();

        return $category;
    }

    public function isInUse(MaterialCategory $category): bool
    {
        return $category->offers()->exists() || $category->needs()->exists();
    }

    /** @return bool false jika kategori masih dipakai dan tidak dihapus */
    public function delete(MaterialCategory $category): bool
    {
        if ($this->isInUse($category)) {
            return false;
        }

        $category->delete();

        return true;
    }
}
