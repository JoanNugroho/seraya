{{-- Pesan untuk pengguna. sukses/info: role="status" (diumumkan sopan); error: role="alert". --}}
@props(['jenis' => 'info'])

@php
    $gaya = [
        'sukses' => 'border-teal/30 bg-biru-tipis text-tinta',
        'info' => 'border-garis bg-white text-tinta',
        'error' => 'border-merah-tombol/40 bg-merah/8 text-tinta',
    ];
    $judul = ['sukses' => 'Berhasil', 'info' => 'Info', 'error' => 'Perlu diperbaiki'];
    $jenis = array_key_exists($jenis, $gaya) ? $jenis : 'info';
@endphp

<div role="{{ $jenis === 'error' ? 'alert' : 'status' }}"
     {{ $attributes->class(['flex gap-3 rounded-2xl border px-5 py-4', $gaya[$jenis]]) }}>
    <span aria-hidden="true" @class([
        'mt-2 size-2.5 flex-none rounded-full',
        'bg-teal' => $jenis === 'sukses',
        'bg-abu' => $jenis === 'info',
        'bg-merah-tombol' => $jenis === 'error',
    ])></span>
    <div class="min-w-0">
        <span class="sr-only">{{ $judul[$jenis] }}:</span>
        {{ $slot }}
    </div>
</div>
