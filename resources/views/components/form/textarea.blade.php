{{-- Area teks berlabel dengan hint opsional dan pesan error. --}}
@props(['name', 'label', 'value' => null, 'rows' => 3, 'required' => false, 'hint' => null])

@php
    $id = $attributes->get('id', str_replace('.', '-', $name));
    $adaError = $errors->has($name);
    $describedby = collect([$hint ? $id.'-hint' : null, $adaError ? $id.'-error' : null])->filter()->join(' ');
@endphp

<div class="mb-5">
    <label for="{{ $id }}" class="mb-1.5 block font-semibold text-tinta">
        {{ $label }}
        @if ($required) <span class="font-normal text-abu">(wajib)</span> @endif
    </label>
    <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" @required($required)
        @if ($adaError) aria-invalid="true" @endif
        @if ($describedby !== '') aria-describedby="{{ $describedby }}" @endif
        {{ $attributes->except('id')->class([
            'block w-full rounded-xl border bg-white px-4 py-3 text-tinta placeholder:text-abu/70',
            'border-merah-tombol' => $adaError,
            'border-garis focus:border-teal' => ! $adaError,
        ]) }}>{{ old($name, $value) }}</textarea>
    @if ($hint)
        <p id="{{ $id }}-hint" class="mt-1.5 text-base text-abu">{{ $hint }}</p>
    @endif
    @if ($adaError)
        <p id="{{ $id }}-error" class="mt-1.5 text-base font-medium text-merah-tombol">{{ $errors->first($name) }}</p>
    @endif
</div>
