{{-- Dropdown berlabel dengan hint opsional dan pesan error. $options: nilai => label. --}}
@props(['name', 'label', 'options' => [], 'value' => null, 'required' => false, 'placeholder' => 'Pilih...', 'hint' => null])

@php
    // "recipe[0][unit]" → kunci error/old "recipe.0.unit", id "recipe-0-unit"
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
    <div class="relative">
        <select id="{{ $id }}" name="{{ $name }}" @required($required)
            @if ($adaError) aria-invalid="true" @endif
            @if ($describedby !== '') aria-describedby="{{ $describedby }}" @endif
            {{ $attributes->except('id')->class([
                'block min-h-12 w-full appearance-none rounded-xl border bg-white pr-11 pl-4 text-tinta',
                'border-merah-tombol' => $adaError,
                'border-garis focus:border-teal' => ! $adaError,
            ]) }}>
            <option value="">{{ $placeholder }}</option>
            @foreach ($options as $optValue => $optLabel)
                <option value="{{ $optValue }}" @selected((string) old($kunci, $value) === (string) $optValue)>{{ $optLabel }}</option>
            @endforeach
        </select>
        <svg aria-hidden="true" class="pointer-events-none absolute top-1/2 right-4 -translate-y-1/2 text-teal" width="14" height="14" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 5 4 4 4-4"/></svg>
    </div>
    @if ($hint)
        <p id="{{ $id }}-hint" class="mt-1.5 text-base text-abu">{{ $hint }}</p>
    @endif
    @if ($adaError)
        <p id="{{ $id }}-error" class="mt-1.5 text-base font-medium text-merah-tombol">{{ $errors->first($kunci) }}</p>
    @endif
</div>
