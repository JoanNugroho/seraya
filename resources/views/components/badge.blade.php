{{--
    Penanda status. Selalu berisi teks (status tidak dibedakan hanya dengan warna).
    <x-badge :status="$item->provider_status" />  → label enum, nada dipilih dari nilainya
    <x-badge nada="teal">Stok habis</x-badge>     → teks bebas
--}}
@props(['status' => null, 'nada' => null])

@php
    $nadaStatus = [
        'pending' => 'biru', 'open' => 'biru',
        'accepted' => 'teal', 'active' => 'teal', 'resolved' => 'teal', 'fulfilled' => 'teal', 'done' => 'teal', 'partially_accepted' => 'teal',
        'rejected' => 'merah', 'cancelled' => 'merah',
        'inactive' => 'abu', 'draft' => 'abu', 'closed' => 'abu', 'dismissed' => 'abu',
    ];
    $nada ??= $status ? ($nadaStatus[$status->value] ?? 'biru') : 'biru';
    $gaya = [
        'biru' => 'bg-biru text-teal',
        'teal' => 'bg-teal text-white',
        'merah' => 'bg-merah-tombol/10 text-merah-tombol ring-1 ring-merah-tombol/30 ring-inset',
        'abu' => 'bg-garis/70 text-tinta',
    ];
@endphp

<span {{ $attributes->class(['inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[15px] leading-tight font-semibold whitespace-nowrap', $gaya[$nada] ?? $gaya['biru']]) }}>
    @if ($nada === 'merah')
        <svg aria-hidden="true" width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="m3 3 6 6M9 3 3 9"/></svg>
    @elseif ($nada === 'teal')
        <svg aria-hidden="true" width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m2.5 6.5 2.5 2.5 4.5-5"/></svg>
    @endif
    {{ $status ? $status->label() : $slot }}
</span>
