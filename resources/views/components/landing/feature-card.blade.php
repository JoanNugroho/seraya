@props(['ikon', 'judul', 'inti' => false, 'poin' => []])

@php
    $ikonSvg = [
        'cari' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
        'daftar' => '<path d="M9 6h11M9 12h11M9 18h11"/><path d="m3 6 1.5 1.5L7 5M3 12l1.5 1.5L7 11"/>',
        'gabung' => '<rect x="3" y="4" width="7" height="7" rx="2"/><rect x="14" y="4" width="7" height="7" rx="2"/><rect x="8.5" y="14" width="7" height="7" rx="2"/>',
        'kirim' => '<path d="M4 12 20 4l-4 16-4-7-8-1Z"/>',
    ][$ikon] ?? '';
@endphp

<article @class([
    'kartu-fitur kartu-kain relative grid min-h-[14.75rem] grid-cols-[auto_1fr] grid-rows-[auto_auto_1fr] items-center gap-x-3 overflow-hidden p-7 pt-9 pb-12 lg:min-h-[16.25rem]',
    // Potongan kain: kepar teal untuk fitur inti, linen biru muda untuk yang lain (gaya di app.css, "Kartu fitur dari kain")
    'kain-kepar-teal' => $inti,
    'kain-linen' => ! $inti,
])>
    <svg aria-hidden="true" width="26" height="26" style="width: 1.625rem; height: 1.625rem" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" @class(['ikon-fitur', 'text-white' => $inti, 'text-teal' => ! $inti])>{!! $ikonSvg !!}</svg>
    <h3 @class(['pr-8 font-sans text-[1.3125rem] font-bold leading-tight', 'text-white' => $inti])>{{ $judul }}</h3>
    <p @class(['col-span-full mt-4 self-start text-[1.0625rem] leading-relaxed', 'text-white/90' => $inti, 'text-abu' => ! $inti])>{{ $slot }}</p>
    @if ($poin)
        <ul @class(['poin-fitur col-span-full mt-4 grid gap-1.5 self-start text-[0.9375rem] font-medium', 'text-white' => $inti, 'text-tinta' => ! $inti])>
            @foreach ($poin as $p)
                <li>{{ $p }}</li>
            @endforeach
        </ul>
    @endif

    {{-- Kancing dijahit di pojok kanan atas, terus berputar pelan (gaya .kancing-kartu di app.css) --}}
    <span class="pita-kancing kancing-kartu" aria-hidden="true"></span>

    {{-- Jarum dan benang: menjahit tepi bawah kartu saat kartu disorot (lihat .kartu-fitur di app.css) --}}
    <span class="jahit-kartu" aria-hidden="true">
        <span class="jahit-benang"></span>
        <span class="jahit-jarum"><svg viewBox="0 0 30 10" fill="none"><path d="M2 5h24" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M26 5l3 0" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/><ellipse cx="7" cy="5" rx="2.6" ry="1.2" fill="var(--color-merah-tombol)"/></svg></span>
    </span>
</article>
