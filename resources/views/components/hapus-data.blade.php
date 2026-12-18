@props(['jenis', 'data', 'form' => null])
@php
    [$rute, $pesan] = match ($jenis) {
        'rencana' => ['buyer.plans.destroy', 'Kebutuhan yang sudah dibuat dari rencana ini tetap ada.'],
        'kebutuhan' => ['buyer.needs.destroy', 'Jika sudah ada permintaan pengadaan, kebutuhan hanya akan ditutup.'],
        'penawaran' => ['provider.offers.destroy', 'Jika sudah dipakai dalam paket atau permintaan, penawaran akan dinonaktifkan.'],
        'kategori' => ['admin.categories.destroy', 'Kategori ini belum dipakai penawaran maupun kebutuhan.'],
    };
@endphp
@once
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/hapus-data.css') }}">
    @endpush
@endonce
@if (!$form)
    <form class="form-hapus-data" method="POST" action="{{ route($rute, $data) }}"
          data-konfirmasi="Hapus {{ $jenis }} ini? {{ $pesan }}">
        @csrf
        @method('DELETE')
@endif
    <button type="submit" class="hapus-data" @if ($form) form="{{ $form }}" @endif>
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M3 6h18M9 6V3h6v3M5 6l1 13a2 2 0 002 2h8a2 2 0 002-2l1-13M10 10v7m4-7v7"/>
        </svg>
        Hapus {{ $jenis }}
    </button>
@if (!$form)
    </form>
@endif
