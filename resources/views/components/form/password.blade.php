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
        <x-ikon nama="kunci" ukuran="size-5" class="pointer-events-none absolute inset-y-0 left-4 my-auto text-abu" />
        <input id="{{ $id }}" name="{{ $name }}" type="password" @required($required)
            @if ($adaError) aria-invalid="true" @endif
            @if ($describedby !== '') aria-describedby="{{ $describedby }}" @endif
            {{ $attributes->except('id')->class([
                'block min-h-12 w-full rounded-xl border bg-white pr-12 pl-12 text-tinta',
                'border-merah-tombol' => $adaError,
                'border-garis focus:border-teal' => ! $adaError,
            ]) }}>
        <button type="button" data-tampilkan-password aria-controls="{{ $id }}" aria-pressed="false"
                aria-label="Tampilkan {{ strtolower($label) }}"
                class="group absolute inset-y-0 right-0 my-auto mr-1 hidden size-11 cursor-pointer place-items-center rounded-lg text-teal hover:bg-biru-tipis">
            <svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round">
                <path d="M2 12Q12-3 22 12Q12 27 2 12Z"/>
                <circle cx="12" cy="12" r="3"/>
                <path class="hidden group-aria-pressed:block" d="M3 3L21 21"/>
            </svg>
        </button>
    </div>
    @if ($hint)
        <p id="{{ $id }}-hint" class="mt-1.5 text-base text-abu">{{ $hint }}</p>
    @endif
    @if ($adaError)
        <p id="{{ $id }}-error" class="mt-1.5 text-base font-medium text-merah-tombol">{{ $errors->first($name) }}</p>
    @endif
</div>
