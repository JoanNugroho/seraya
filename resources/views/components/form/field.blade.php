{{--
    Input berlabel dengan hint opsional dan pesan error.
    Atribut lain (step, min, placeholder, autocomplete, accept, multiple) diteruskan ke <input>.
--}}
@props(['name', 'label', 'type' => 'text', 'value' => null, 'required' => false, 'hint' => null])

@php
    // "photos[]" → kunci error "photos", id "photos"; "items.0.qty" → id "items-0-qty"
    $kunci = trim(str_replace(['[]', '[', ']'], ['', '.', ''], $name), '.');
    $id = $attributes->get('id', str_replace('.', '-', $kunci));
    $adaError = $errors->has($kunci);
    $describedby = collect([$hint ? $id.'-hint' : null, $adaError ? $id.'-error' : null])->filter()->join(' ');
@endphp

<div class="mb-5">
    <label for="{{ $id }}" class="mb-1.5 block font-semibold text-tinta">
        {{ $label }}
        @if ($required) <span class="font-normal text-abu">(wajib)</span> @endif
    </label>
    <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}"
        @if (! in_array($type, ['password', 'file'], true)) value="{{ old($kunci, $value) }}" @endif
        @required($required)
        @if ($adaError) aria-invalid="true" @endif
        @if ($describedby !== '') aria-describedby="{{ $describedby }}" @endif
        {{ $attributes->except('id')->class([
            'block w-full rounded-xl border bg-white px-4 text-tinta placeholder:text-abu/70',
            'min-h-12' => $type !== 'file',
            'py-2.5 file:mr-4 file:min-h-11 file:rounded-full file:border-0 file:bg-biru-tipis file:px-5 file:font-semibold file:text-teal' => $type === 'file',
            'border-merah-tombol' => $adaError,
            'border-garis focus:border-teal' => ! $adaError,
        ]) }}>
    @if ($hint)
        <p id="{{ $id }}-hint" class="mt-1.5 text-base text-abu">{{ $hint }}</p>
    @endif
    @if ($adaError)
        <p id="{{ $id }}-error" class="mt-1.5 text-base font-medium text-merah-tombol">{{ $errors->first($kunci) }}</p>
    @endif
</div>
