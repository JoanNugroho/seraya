{{-- Paginasi sederhana (tanpa nomor halaman). --}}
@if ($paginator->hasPages())
    @php
        $kelasTautan = 'inline-flex min-h-12 items-center justify-center rounded-full px-5 font-semibold no-underline';
    @endphp
    <nav role="navigation" aria-label="Navigasi halaman" class="flex justify-between gap-3">
        @if ($paginator->onFirstPage())
            <span class="{{ $kelasTautan }} text-abu/60" aria-disabled="true">Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $kelasTautan }} bg-white text-teal ring-[1.5px] ring-garis ring-inset hover:ring-teal-logo">Sebelumnya</a>
        @endif

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $kelasTautan }} bg-white text-teal ring-[1.5px] ring-garis ring-inset hover:ring-teal-logo">Berikutnya</a>
        @else
            <span class="{{ $kelasTautan }} text-abu/60" aria-disabled="true">Berikutnya</span>
        @endif
    </nav>
@endif
