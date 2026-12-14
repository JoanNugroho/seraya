{{--
    Input password dengan tombol "Tampilkan" (lihat resources/js/aplikasi.js).
    Nilai lama tidak pernah diisi ulang.
--}}
@props(['name', 'label', 'required' => false, 'hint' => null])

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
    <div class="relative">
        <input id="{{ $id }}" name="{{ $name }}" type="password" @required($required)
            @if ($adaError) aria-invalid="true" @endif
            @if ($describedby !== '') aria-describedby="{{ $describedby }}" @endif
            {{ $attributes->except('id')->class([
                'block min-h-12 w-full rounded-xl border bg-white pr-32 pl-4 text-tinta',
                'border-merah-tombol' => $adaError,
                'border-garis focus:border-teal' => ! $adaError,
            ]) }}>
        <button type="button" data-tampilkan-password aria-controls="{{ $id }}" aria-pressed="false"
                class="absolute inset-y-0 right-0 my-auto mr-1 min-h-11 min-w-11 rounded-lg px-3 text-base font-semibold text-teal hover:bg-biru-tipis">
            Tampilkan<span class="sr-only"> password</span>
        </button>
    </div>
    @if ($hint)
        <p id="{{ $id }}-hint" class="mt-1.5 text-base text-abu">{{ $hint }}</p>
    @endif
    @if ($adaError)
        <p id="{{ $id }}-error" class="mt-1.5 text-base font-medium text-merah-tombol">{{ $errors->first($name) }}</p>
    @endif
</div>
