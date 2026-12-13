{{-- Dropdown berlabel sederhana dengan pesan error. $options: nilai => label. --}}
@props(['name', 'label', 'options' => [], 'value' => null, 'required' => false, 'placeholder' => 'Pilih...'])

<div class="mb-4">
    <label for="{{ $name }}" class="mb-1 block font-semibold">{{ $label }}</label>
    <select id="{{ $name }}" name="{{ $name }}" @required($required)
        @error($name) aria-invalid="true" @enderror
        {{ $attributes->merge(['class' => 'block min-h-12 w-full rounded-lg border border-garis bg-white px-3']) }}>
        <option value="">{{ $placeholder }}</option>
        @foreach ($options as $optValue => $optLabel)
            <option value="{{ $optValue }}" @selected((string) old($name, $value) === (string) $optValue)>{{ $optLabel }}</option>
        @endforeach
    </select>
    @error($name)
        <p class="mt-1 text-base text-merah-tombol">{{ $message }}</p>
    @enderror
</div>
