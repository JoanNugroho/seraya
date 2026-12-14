{{-- Paginasi SERAYA (menggantikan tampilan bawaan Laravel). Tautan memakai URL paginator, jadi filter di query string ikut terbawa. --}}
@if ($paginator->hasPages())
    @php
        $kelasTautan = 'inline-flex min-h-12 min-w-12 items-center justify-center rounded-full px-4 font-semibold no-underline';
    @endphp
    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-wrap items-center justify-between gap-4">
        <p class="text-base text-abu">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }}
        </p>

        <ul class="flex flex-wrap items-center gap-1.5">
            <li>
                @if ($paginator->onFirstPage())
                    <span class="{{ $kelasTautan }} text-abu/60" aria-disabled="true">Sebelumnya</span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $kelasTautan }} bg-white text-teal ring-[1.5px] ring-garis ring-inset hover:ring-teal-logo">Sebelumnya</a>
                @endif
            </li>

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="hidden sm:block"><span class="{{ $kelasTautan }} px-2! text-abu" aria-hidden="true">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li class="hidden sm:block">
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="{{ $kelasTautan }} bg-teal text-white"><span class="sr-only">Halaman </span>{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="{{ $kelasTautan }} text-tinta hover:bg-biru-tipis"><span class="sr-only">Halaman </span>{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            <li class="px-2 text-base text-abu sm:hidden">Hal. {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</li>

            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $kelasTautan }} bg-white text-teal ring-[1.5px] ring-garis ring-inset hover:ring-teal-logo">Berikutnya</a>
                @else
                    <span class="{{ $kelasTautan }} text-abu/60" aria-disabled="true">Berikutnya</span>
                @endif
            </li>
        </ul>
    </nav>
@endif
