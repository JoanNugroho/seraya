{{--
    Sakelar (checkbox asli dengan role="switch"), mis. untuk menandai atribut kebutuhan sebagai "Wajib".
    Tidak pernah disabled; keadaan "belum bisa dipakai" cukup ditunjukkan dengan gaya dan keterangan.
    konteks: teks tambahan khusus pembaca layar, mis. label="Wajib" konteks="Warna" → "Wajib: Warna".
--}}
@props(['name', 'label', 'checked' => false, 'hint' => null, 'konteks' => null])

@php
    $id = $attributes->get('id', str_replace('.', '-', $name));
    $tercentang = session()->hasOldInput() ? (bool) old($name) : (bool) $checked;
@endphp

<label for="{{ $id }}" {{ $attributes->except('id')->class(['sakelar inline-flex min-h-12 cursor-pointer items-center gap-3']) }}>
    <input id="{{ $id }}" type="checkbox" role="switch" name="{{ $name }}" value="1"{!! $tercentang ? ' checked' : '' !!}
        @if ($hint) aria-describedby="{{ $id }}-hint" @endif
        class="sakelar-input">
    <span class="font-semibold text-tinta">{{ $label }}@if ($konteks)<span class="sr-only">: {{ $konteks }}</span>@endif</span>
    @if ($hint)
        <span id="{{ $id }}-hint" class="text-base text-abu">{{ $hint }}</span>
    @endif
</label>
