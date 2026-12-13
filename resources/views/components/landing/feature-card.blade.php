@props(['ikon', 'judul', 'inti' => false])

@php
    $ikonSvg = [
        'cari' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
        'daftar' => '<path d="M9 6h11M9 12h11M9 18h11"/><path d="m3 6 1.5 1.5L7 5M3 12l1.5 1.5L7 11"/>',
        'gabung' => '<rect x="3" y="4" width="7" height="7" rx="2"/><rect x="14" y="4" width="7" height="7" rx="2"/><rect x="8.5" y="14" width="7" height="7" rx="2"/>',
        'kirim' => '<path d="M4 12 20 4l-4 16-4-7-8-1Z"/>',
    ][$ikon] ?? '';
@endphp

<article @class([
    'grid grid-cols-[auto_1fr] content-start items-center gap-x-3 rounded-[18px] p-6.5',
    'bg-teal' => $inti,
    'bg-white ring-1 ring-garis ring-inset' => ! $inti,
])>
    <svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" @class(['text-white' => $inti, 'text-teal' => ! $inti])>{!! $ikonSvg !!}</svg>
    <h3 @class(['font-sans text-[19px] font-bold leading-tight', 'text-white' => $inti])>{{ $judul }}</h3>
    <p @class(['col-span-full mt-3.5 text-base', 'text-white/90' => $inti, 'text-abu' => ! $inti])>{{ $slot }}</p>
</article>
