{{--
    Field form kebutuhan. Setiap atribut bisa ditandai "Wajib" (penawaran yang tidak
    memenuhi langsung dikeluarkan) atau dibiarkan sebagai preferensi (hanya memengaruhi skor).
    Atribut yang dikosongkan tidak dipakai.
--}}
@php
    $wajib = function (string $name, bool $checked) {
        $isChecked = old($name, $checked) ? 'checked' : '';

        return '<label class="mb-4 -mt-2 inline-flex min-h-12 items-center gap-2"><input type="checkbox" name="'.$name.'" value="1" class="size-5" '.$isChecked.'> Wajib</label>';
    };
@endphp

<x-form.field name="title" label="Nama kebutuhan" :value="$need->title" required placeholder="mis. Bahan tas jeans" />
<x-form.field name="required_quantity" label="Jumlah dibutuhkan" type="number" step="0.01" :value="$need->required_quantity" required />
<x-form.select name="unit" label="Satuan (selalu wajib sama)" :options="$units" :value="$need->unit?->value" required />

<fieldset class="mb-6 rounded-lg border border-garis p-4">
    <legend class="px-2 font-semibold">Spesifikasi material</legend>
    <p class="mb-4 text-base text-abu">Kosongkan yang tidak penting. Centang "Wajib" bila penawaran harus memenuhi atribut itu.</p>

    <x-form.select name="category_id" label="Jenis (kategori)" :options="$categories" :value="$criteria->categoryId" placeholder="Bebas" />
    {!! $wajib('category_required', $criteria->categoryRequired) !!}

    <x-form.select name="thickness" label="Ketebalan" :options="$thicknesses" :value="$criteria->thickness?->value" placeholder="Bebas" />
    {!! $wajib('thickness_required', $criteria->thicknessRequired) !!}

    <x-form.field name="length" label="Panjang minimal (cm)" type="number" step="0.01" :value="$criteria->length" />
    <x-form.field name="width" label="Lebar minimal (cm)" type="number" step="0.01" :value="$criteria->width" />
    {!! $wajib('dimension_required', $criteria->dimensionRequired) !!}

    <x-form.select name="condition" label="Kondisi minimal" :options="$conditions" :value="$criteria->minCondition?->value" placeholder="Bebas" />
    {!! $wajib('condition_required', $criteria->conditionRequired) !!}

    <x-form.field name="color" label="Warna" :value="$criteria->color" />
    {!! $wajib('color_required', $criteria->colorRequired) !!}

    <x-form.field name="pattern" label="Pola/motif" :value="$criteria->pattern" />
    {!! $wajib('pattern_required', $criteria->patternRequired) !!}
</fieldset>

<fieldset class="mb-6 rounded-lg border border-garis p-4">
    <legend class="px-2 font-semibold">Jika digabung dari beberapa penyedia</legend>
    <label class="flex min-h-12 items-center gap-2">
        <input type="checkbox" name="uniform_color" value="1" class="size-5" @checked(old('uniform_color', $criteria->uniformColor))>
        Semua kain dalam satu paket harus sama warnanya
    </label>
    <label class="flex min-h-12 items-center gap-2">
        <input type="checkbox" name="uniform_pattern" value="1" class="size-5" @checked(old('uniform_pattern', $criteria->uniformPattern))>
        Semua kain dalam satu paket harus sama polanya
    </label>
</fieldset>
