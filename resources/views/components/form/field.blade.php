{{--
    Input berlabel dengan hint opsional dan pesan error.
    Atribut lain (step, min, placeholder, autocomplete, accept, multiple) diteruskan ke <input>.
    awalan/akhiran: teks kecil di dalam kotak input, mis. awalan="Rp" akhiran="kg".
    Akhiran punya atribut data-akhiran supaya bisa diperbarui JS (lihat satuan di form penawaran).
--}}
@props(['name', 'label', 'type' => 'text', 'value' => null, 'required' => false, 'hint' => null, 'awalan' => null, 'akhiran' => null])

@php
    // "photos[]" → kunci error "photos", id "photos"; "items.0.qty" → id "items-0-qty"
    $kunci = trim(str_replace(['[]', '[', ']'], ['', '.', ''], $name), '.');
    $id = $attributes->get('id', str_replace('.', '-', $kunci));
    $adaError = $errors->has($kunci);
    $describedby = collect([$akhiran ? $id.'-akhiran' : null, $hint ? $id.'-hint' : null, $adaError ? $id.'-error' : null])->filter()->join(' ');
@endphp

<div class="mb-5">
    <label for="{{ $id }}" class="mb-1.5 block font-semibold text-tinta">
        {{ $label }}
        @if ($required) <span class="font-normal text-abu">(wajib)</span> @endif
    </label>
    <div class="relative">
    @if ($awalan)
        <span aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-4 flex items-center font-semibold text-abu">{{ $awalan }}</span>
    @endif
    <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}"
        @if (! in_array($type, ['password', 'file'], true)) value="{{ old($kunci, $value) }}" @endif
        @required($required)
        @if ($adaError) aria-invalid="true" @endif
        @if ($describedby !== '') aria-describedby="{{ $describedby }}" @endif
        {{ $attributes->except(['id', 'data-pola'])->class([
            'block w-full rounded-xl border bg-white px-4 text-tinta placeholder:text-abu/70',
            'min-h-12' => $type !== 'file',
            'py-2.5 file:mr-4 file:min-h-11 file:rounded-full file:border-0 file:bg-biru-tipis file:px-5 file:font-semibold file:text-teal' => $type === 'file',
            'border-merah-tombol' => $adaError,
            'border-garis focus:border-teal' => ! $adaError,
            'pl-12' => $awalan,
            'pr-28' => $akhiran,
        ]) }}>
    @if ($akhiran)
        <span id="{{ $id }}-akhiran" data-akhiran {{ $attributes->only('data-pola') }} class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-abu">{{ $akhiran }}</span>
    @endif
    </div>
    @if ($hint)
        <p id="{{ $id }}-hint" class="mt-1.5 text-base text-abu">{{ $hint }}</p>
    @endif
    @if ($adaError)
        <p id="{{ $id }}-error" class="mt-1.5 text-base font-medium text-merah-tombol">{{ $errors->first($kunci) }}</p>
    @endif
</div>
