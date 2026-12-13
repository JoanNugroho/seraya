<?php

namespace App\DTOs;

use App\Enums\MaterialCondition;
use App\Enums\Thickness;
use App\Enums\Unit;

/**
 * Filter katalog material yang sudah tervalidasi.
 */
final readonly class CatalogFilters
{
    public const SORTS = ['terbaru', 'harga_termurah', 'stok_terbanyak'];

    public function __construct(
        public ?string $q = null,
        public ?int $categoryId = null,
        public ?Thickness $thickness = null,
        public ?MaterialCondition $minCondition = null,
        public ?Unit $unit = null,
        public ?string $location = null,
        public ?string $color = null,
        public ?float $minQuantity = null,
        public ?float $maxPrice = null,
        public string $sort = 'terbaru',
    ) {}

    /** @param  array<string, mixed>  $data  hasil validasi CatalogFilterRequest */
    public static function fromArray(array $data): self
    {
        $text = fn (string $key) => filled($data[$key] ?? null) ? trim((string) $data[$key]) : null;
        $number = fn (string $key) => filled($data[$key] ?? null) ? (float) $data[$key] : null;

        return new self(
            q: $text('q'),
            categoryId: filled($data['category_id'] ?? null) ? (int) $data['category_id'] : null,
            thickness: Thickness::tryFrom((string) ($data['thickness'] ?? '')),
            minCondition: MaterialCondition::tryFrom((string) ($data['min_condition'] ?? '')),
            unit: Unit::tryFrom((string) ($data['unit'] ?? '')),
            location: $text('location'),
            color: $text('color'),
            minQuantity: $number('min_quantity'),
            maxPrice: $number('max_price'),
            sort: $data['sort'] ?? 'terbaru',
        );
    }
}
