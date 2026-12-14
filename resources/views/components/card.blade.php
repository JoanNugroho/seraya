{{-- Panel isi. nada: putih (bawaan) atau biru (panel pendukung/filter, bagian 30% palet). --}}
@props(['nada' => 'putih', 'as' => 'div'])

<{{ $as }} {{ $attributes->class([
    'rounded-3xl p-5 sm:p-7',
    'border border-garis bg-white' => $nada !== 'biru',
    'bg-biru-tipis' => $nada === 'biru',
]) }}>
    {{ $slot }}
</{{ $as }}>
