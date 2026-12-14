{{-- Ikon garis 24x24 (SVG inline, hiasan: selalu disertai teks). nama: home | grid | box | inbox | clipboard | user | users | tag | flag | check | kunci | panah --}}
@props(['nama', 'ukuran' => 'size-6'])

<svg {{ $attributes->merge(['class' => 'shrink-0 '.$ukuran]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    @switch($nama)
        @case('home')
            <path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/><path d="M10 20v-6h4v6"/>
            @break
        @case('grid')
            <rect x="4" y="4" width="7" height="7" rx="1.5"/><rect x="13" y="4" width="7" height="7" rx="1.5"/><rect x="4" y="13" width="7" height="7" rx="1.5"/><rect x="13" y="13" width="7" height="7" rx="1.5"/>
            @break
        @case('box')
            <path d="M21 8l-9-5-9 5 9 5 9-5z"/><path d="M3 8v8l9 5 9-5V8"/><path d="M12 13v8"/>
            @break
        @case('inbox')
            <path d="M3 13h5l1 3h6l1-3h5"/><path d="M5 5h14l2 8v6H3v-6l2-8z"/>
            @break
        @case('clipboard')
            <rect x="6" y="4" width="12" height="17" rx="2"/><path d="M9 4h6v3H9z"/><path d="M9 12h6M9 16h4"/>
            @break
        @case('user')
            <circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>
            @break
        @case('users')
            <circle cx="9" cy="8" r="3.5"/><path d="M2 20c0-3.5 3-5.5 7-5.5s7 2 7 5.5"/><path d="M16 4.6a3.5 3.5 0 010 6.8M18 14.7c2.4.6 4 2.3 4 5.3"/>
            @break
        @case('tag')
            <path d="M3 12V4h8l10 10-8 8L3 12z"/><circle cx="7.5" cy="8.5" r="1.2"/>
            @break
        @case('flag')
            <path d="M5 21V4"/><path d="M5 4h12l-2 4 2 4H5"/>
            @break
        @case('check')
            <path d="M4 12.5l5 5L20 6.5"/>
            @break
        @case('kunci')
            <rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 018 0v3"/>
            @break
        @case('panah')
            <path d="M9 5l7 7-7 7"/>
            @break
    @endswitch
</svg>
