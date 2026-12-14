{{--
    Kotak centang berlabel. Label membungkus input supaya seluruh baris (≥48px) bisa disentuh.
    Nilai lama (old) dipakai setelah validasi gagal; tanpa old, pakai $checked.
--}}
@props(['name', 'label', 'checked' => false, 'value' => '1', 'hint' => null])

@php
    $id = $attributes->get('id', str_replace('.', '-', $name));
    $tercentang = session()->hasOldInput() ? (bool) old($name) : (bool) $checked;
@endphp

<div {{ $attributes->only('class')->class(['mb-3']) }}>
    <label for="{{ $id }}" class="flex min-h-12 cursor-pointer items-start gap-3 py-2.5">
        <input id="{{ $id }}" type="checkbox" name="{{ $name }}" value="{{ $value }}" @checked($tercentang)
            @if ($hint) aria-describedby="{{ $id }}-hint" @endif
            {{ $attributes->except(['class', 'id']) }}
            class="mt-0.5 size-6 flex-none cursor-pointer rounded-md accent-teal">
        <span>
            <span class="block text-tinta">{{ $label }}</span>
            @if ($hint)
                <span id="{{ $id }}-hint" class="mt-0.5 block text-base text-abu">{{ $hint }}</span>
            @endif
        </span>
    </label>
</div>
