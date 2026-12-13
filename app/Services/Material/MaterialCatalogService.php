<?php

namespace App\Services\Material;

use App\DTOs\CatalogFilters;
use App\Enums\MaterialCondition;
use App\Models\MaterialOffer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/**
 * Pencarian dan filter katalog material. Hanya penawaran yang tersedia
 * (aktif, stok > 0, pemilik aktif) yang ditampilkan.
 */
class MaterialCatalogService
{
    /** Karakter escape LIKE yang sama di SQLite dan MySQL. */
    private const LIKE_ESCAPE = '!';

    public function search(CatalogFilters $f, int $perPage = 12): LengthAwarePaginator
    {
        $query = MaterialOffer::query()
            ->available()
            ->with(['category', 'provider', 'images']);

        if ($f->q !== null) {
            $query->where(function (Builder $q) use ($f) {
                foreach (['title', 'description', 'color', 'pattern'] as $column) {
                    $this->orLike($q, $column, $f->q);
                }
            });
        }

        $query
            ->when($f->categoryId, fn (Builder $q, int $id) => $q->where('category_id', $id))
            ->when($f->thickness, fn (Builder $q) => $q->where('thickness', $f->thickness))
            ->when($f->unit, fn (Builder $q) => $q->where('unit', $f->unit))
            ->when($f->minCondition, fn (Builder $q) => $q->whereIn('condition', $this->conditionsAtLeast($f->minCondition)))
            ->when($f->location, fn (Builder $q, string $v) => $this->like($q, 'location', $v))
            ->when($f->color, fn (Builder $q, string $v) => $this->like($q, 'color', $v))
            ->when($f->minQuantity !== null, fn (Builder $q) => $q->where('quantity_available', '>=', $f->minQuantity))
            ->when($f->maxPrice !== null, fn (Builder $q) => $q->whereNotNull('price')->where('price', '<=', $f->maxPrice));

        match ($f->sort) {
            'harga_termurah' => $query->orderByRaw('price is null')->orderBy('price'),
            'stok_terbanyak' => $query->orderByDesc('quantity_available'),
            default => $query->latest(),
        };

        return $query->orderByDesc('id')->paginate($perPage)->withQueryString();
    }

    /** @return list<string> */
    private function conditionsAtLeast(MaterialCondition $min): array
    {
        return array_values(array_map(
            fn (MaterialCondition $c) => $c->value,
            array_filter(MaterialCondition::cases(), fn (MaterialCondition $c) => $c->level() >= $min->level()),
        ));
    }

    private function like(Builder $q, string $column, string $term): void
    {
        $q->whereRaw("lower({$column}) like ? escape '".self::LIKE_ESCAPE."'", [$this->pattern($term)]);
    }

    private function orLike(Builder $q, string $column, string $term): void
    {
        $q->orWhereRaw("lower({$column}) like ? escape '".self::LIKE_ESCAPE."'", [$this->pattern($term)]);
    }

    /** "50%" dicari sebagai teks, bukan wildcard. */
    private function pattern(string $term): string
    {
        $e = self::LIKE_ESCAPE;
        $escaped = str_replace([$e, '%', '_'], [$e.$e, $e.'%', $e.'_'], mb_strtolower($term));

        return '%'.$escaped.'%';
    }
}
