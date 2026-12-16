@extends('layouts.public')

@section('content')
    {{--
        Lapisan: latar hero (z-0) → jalur kain yang sudah terbentang (z-1) → isi section (z-2).
        Gulungan 3D digambar di canvas fixed di atas isi (lihat resources/js/kain-gulung.js).
    --}}
    <div data-kain class="relative [--kain-w:min(76.5rem,100vw-1rem)]">
        <div class="pointer-events-none absolute inset-x-0 top-0 z-0 h-[56.25rem] bg-linear-to-b from-biru-tipis to-krem" aria-hidden="true"></div>
        <div data-kain-jalur class="kain-jalur pointer-events-none absolute left-1/2 z-[1] w-[var(--kain-w)] -translate-x-1/2" aria-hidden="true"></div>

        @include('landing.sections.hero')
        {{-- Isi di bawah gulungan baru terlihat setelah kainnya terbentang (diatur kain-gulung.js) --}}
        <div data-kain-isi class="relative z-[2]">
        @include('landing.sections.fitur')
        <x-landing.jahitan />
        @include('landing.sections.contoh-kasus')
        @include('landing.sections.dashboard')
        <x-landing.jahitan />
        @include('landing.sections.cara-kerja')
        @include('landing.sections.penyedia-dampak')
        <x-landing.jahitan />
        @include('landing.sections.cta')
        </div>
    </div>
@endsection
