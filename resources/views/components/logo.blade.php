@props(['prioritas' => false])
{{-- Wordmark SERAYA: potongan kecil (396×123, ~27 KB) dari docs/assets/seraya-logo.webp, bukan file penuh 90 KB yang dipotong dengan CSS. --}}
<img src="{{ asset('images/seraya-wordmark.webp') }}" alt="SERAYA" width="132" height="41"
     @if ($prioritas) fetchpriority="high" @else loading="lazy" decoding="async" @endif
     {{ $attributes->merge(['class' => 'block h-[2.5625rem] w-[8.25rem] flex-none']) }}>
