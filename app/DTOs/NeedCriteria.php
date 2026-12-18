<?php

namespace App\DTOs;

use App\Enums\MaterialCondition;
use App\Enums\Thickness;
use App\Models\MaterialOffer;

/**
 * Kriteria kebutuhan material: setiap atribut punya nilai target dan tanda wajib/preferensi.
 *
 * Satu-satunya penerjemah antara form, kolom JSON material_needs
 * (required_attributes / preferred_attributes), dan mesin matching.
 * Atribut yang tidak diisi tidak disimpan dan tidak dinilai.
 *
 * Format JSON: satu kunci hanya ada di salah satu objek.
 *   category_id (int), thickness (Thickness), length & width (cm, minimal),
 *   condition (MaterialCondition, minimal), color, pattern (huruf kecil),
 *   uniform_color, uniform_pattern (bool, selalu wajib).
 */
final readonly class NeedCriteria
{
    public function __construct(
        public ?int $categoryId = null,
        public bool $categoryRequired = false,
        public ?Thickness $thickness = null,
        public bool $thicknessRequired = false,
        public ?float $length = null,
        public ?float $width = null,
        public bool $dimensionRequired = false,
        public ?MaterialCondition $minCondition = null,
        public bool $conditionRequired = false,
        public ?string $color = null,
        public bool $colorRequired = false,
        public ?string $pattern = null,
        public bool $patternRequired = false,
        public bool $uniformColor = false,
        public bool $uniformPattern = false,
        /** @var list<array{id:?int,name:string}> Campuran atau jenis di luar katalog. */
        public array $fabrics = [],
    ) {}

    /** @param  array<string, mixed>  $v  input form tervalidasi */
    public static function fromForm(array $v): self
    {
        $flag = fn (string $key) => filter_var($v[$key] ?? false, FILTER_VALIDATE_BOOL);

        return self::make(
            fabrics: $v['fabric_choices'] ?? [],
            categoryId: $v['category_id'] ?? null, categoryRequired: $flag('category_required'),
            thickness: $v['thickness'] ?? null, thicknessRequired: $flag('thickness_required'),
            length: $v['length'] ?? null, width: $v['width'] ?? null, dimensionRequired: $flag('dimension_required'),
            condition: $v['condition'] ?? null, conditionRequired: $flag('condition_required'),
            color: $v['color'] ?? null, colorRequired: $flag('color_required'),
            pattern: $v['pattern'] ?? null, patternRequired: $flag('pattern_required'),
            uniformColor: $flag('uniform_color'), uniformPattern: $flag('uniform_pattern'),
        );
    }

    /**
     * @param  array<string, mixed>|null  $required
     * @param  array<string, mixed>|null  $preferred
     */
    public static function fromJson(?array $required, ?array $preferred): self
    {
        $required ??= [];
        $all = $required + ($preferred ?? []);
        $isRequired = fn (string $key) => array_key_exists($key, $required);

        return self::make(
            categoryId: $all['category_id'] ?? null, categoryRequired: $isRequired('category_id') || $isRequired('fabrics'),
            fabrics: $all['fabrics'] ?? [],
            thickness: $all['thickness'] ?? null, thicknessRequired: $isRequired('thickness'),
            length: $all['length'] ?? null, width: $all['width'] ?? null,
            dimensionRequired: $isRequired('length') || $isRequired('width'),
            condition: $all['condition'] ?? null, conditionRequired: $isRequired('condition'),
            color: $all['color'] ?? null, colorRequired: $isRequired('color'),
            pattern: $all['pattern'] ?? null, patternRequired: $isRequired('pattern'),
            uniformColor: ($required['uniform_color'] ?? false) === true,
            uniformPattern: ($required['uniform_pattern'] ?? false) === true,
        );
    }

    /**
     * @return array{0: array<string, mixed>, 1: array<string, mixed>} [required, preferred]
     */
    public function toJson(): array
    {
        $required = [];
        $preferred = [];
        $put = function (string $key, mixed $value, bool $isRequired) use (&$required, &$preferred) {
            if ($value === null) {
                return;
            }
            $isRequired ? $required[$key] = $value : $preferred[$key] = $value;
        };

        $put('category_id', $this->categoryId, $this->categoryRequired);
        $put('fabrics', $this->fabrics ?: null, $this->categoryRequired);
        $put('thickness', $this->thickness?->value, $this->thicknessRequired);
        $put('length', $this->length, $this->dimensionRequired);
        $put('width', $this->width, $this->dimensionRequired);
        $put('condition', $this->minCondition?->value, $this->conditionRequired);
        $put('color', $this->color, $this->colorRequired);
        $put('pattern', $this->pattern, $this->patternRequired);
        if ($this->uniformColor) {
            $required['uniform_color'] = true;
        }
        if ($this->uniformPattern) {
            $required['uniform_pattern'] = true;
        }

        return [$required, $preferred];
    }

    public function hasDimension(): bool
    {
        return $this->length !== null || $this->width !== null;
    }

    /**
     * Atribut yang terisi, berurutan, untuk ditampilkan ke pengguna.
     *
     * @return list<array{key: string, label: string, required: bool}>
     */
    public function filledAttributes(): array
    {
        $rows = [
            ['category_id', 'Jenis', $this->categoryId !== null || $this->fabrics !== [], $this->categoryRequired],
            ['thickness', 'Ketebalan', $this->thickness !== null, $this->thicknessRequired],
            ['dimension', 'Dimensi', $this->hasDimension(), $this->dimensionRequired],
            ['condition', 'Kondisi minimal', $this->minCondition !== null, $this->conditionRequired],
            ['color', 'Warna', $this->color !== null, $this->colorRequired],
            ['pattern', 'Pola', $this->pattern !== null, $this->patternRequired],
            ['uniform_color', 'Warna seragam dalam satu paket', $this->uniformColor, true],
            ['uniform_pattern', 'Pola seragam dalam satu paket', $this->uniformPattern, true],
        ];

        $filled = [];
        foreach ($rows as [$key, $label, $isFilled, $isRequired]) {
            if ($isFilled) {
                $filled[] = ['key' => $key, 'label' => $label, 'required' => $isRequired];
            }
        }

        return $filled;
    }

    /** Satu penawaran mewakili satu jenis. Kategori resmi didahulukan. */
    public function fabricIndex(MaterialOffer $offer): ?int
    {
        foreach ($this->fabrics as $i => $fabric) {
            if ($fabric['id'] !== null && $fabric['id'] === (int) $offer->category_id) {
                return $i;
            }
        }
        foreach ($this->fabrics as $i => $fabric) {
            if ($fabric['id'] !== null) {
                continue;
            }
            // Nama bebas harus cocok dengan kategori atau frasa utuh pada judul.
            $name = $fabric['name'];
            if (mb_strtolower($name) === mb_strtolower((string) $offer->category?->name)
                || preg_match('/(?<![\pL\pN])'.preg_quote($name, '/').'(?![\pL\pN])/iu', $offer->title)) {
                return $i;
            }
        }

        return null;
    }

    public function matchesFabric(MaterialOffer $offer): bool
    {
        return $this->fabrics ? $this->fabricIndex($offer) !== null : $offer->category_id === $this->categoryId;
    }

    /** Membersihkan nilai mentah; flag wajib gugur bila nilainya kosong. */
    private static function make(
        mixed $categoryId, bool $categoryRequired,
        mixed $thickness, bool $thicknessRequired,
        mixed $length, mixed $width, bool $dimensionRequired,
        mixed $condition, bool $conditionRequired,
        mixed $color, bool $colorRequired,
        mixed $pattern, bool $patternRequired,
        bool $uniformColor, bool $uniformPattern, array $fabrics,
    ): self {
        $categoryId = is_numeric($categoryId) && (int) $categoryId > 0 ? (int) $categoryId : null;
        $thickness = is_string($thickness) ? Thickness::tryFrom($thickness) : null;
        $condition = is_string($condition) ? MaterialCondition::tryFrom($condition) : null;
        $length = self::positive($length);
        $width = self::positive($width);
        $color = self::text($color);
        $pattern = self::text($pattern);

        return new self(
            categoryId: $categoryId,
            categoryRequired: $categoryRequired && ($categoryId !== null || $fabrics !== []),
            fabrics: $fabrics,
            thickness: $thickness,
            thicknessRequired: $thicknessRequired && $thickness !== null,
            length: $length,
            width: $width,
            dimensionRequired: $dimensionRequired && ($length !== null || $width !== null),
            minCondition: $condition,
            conditionRequired: $conditionRequired && $condition !== null,
            color: $color,
            colorRequired: $colorRequired && $color !== null,
            pattern: $pattern,
            patternRequired: $patternRequired && $pattern !== null,
            uniformColor: $uniformColor,
            uniformPattern: $uniformPattern,
        );
    }

    private static function positive(mixed $value): ?float
    {
        return is_numeric($value) && (float) $value > 0 ? (float) $value : null;
    }

    private static function text(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }
        $value = mb_strtolower(trim($value));

        return $value === '' ? null : $value;
    }
}
