{{-- Input berlabel sederhana dengan pesan error. --}}
@props(['name', 'label', 'type' => 'text', 'value' => null, 'required' => false])

<div class="mb-4">
    <label for="{{ $name }}" class="mb-1 block font-semibold">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
        value="{{ $type === 'password' ? '' : old($name, $value) }}"
        @required($required)
        @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror
        {{ $attributes->merge(['class' => 'block min-h-12 w-full rounded-lg border border-garis bg-white px-3']) }}>
    @error($name)
        <p id="{{ $name }}-error" class="mt-1 text-base text-merah-tombol">{{ $message }}</p>
    @enderror
</div>
