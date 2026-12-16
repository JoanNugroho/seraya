{{--
    Cara kerjanya: seutas benang merah terjahit dari langkah ke langkah mengikuti scroll (resources/js/benang-langkah.js).
    Tanpa JS atau dengan prefers-reduced-motion, keempat langkah langsung tampil lengkap dengan garis jahitan biasa.
--}}
<section id="cara-kerja" class="relative z-[2] pb-20 sm:pb-28">
    <div class="mx-auto w-[min(72.5rem,100%-3rem)]">
        <h2 class="text-[clamp(2rem,4vw,2.875rem)]"><span class="kata-muncul text-merah-tombol">Cara</span> kerjanya</h2>

        <div data-benang class="benang-langkah relative mt-13">
            {{-- Jalur benang digambar JS dari posisi tiap nomor langkah --}}
            <svg data-benang-svg class="pointer-events-none absolute inset-0 size-full overflow-visible" aria-hidden="true" focusable="false">
                <path data-benang-jalur class="benang-jalur" fill="none" />
                <path data-benang-isi class="benang-isi" fill="none" />
                <g data-benang-jarum class="benang-jarum">
                    <path d="M-18 0 H9" />
                    <ellipse cx="-12" cy="0" rx="3.4" ry="1.7" />
                </g>
            </svg>

            <ol class="benang-daftar relative grid gap-y-12 lg:grid-cols-4">
                @foreach ($langkah as $i => $l)
                    <li data-langkah class="langkah relative">
                        <span data-simpul class="langkah-nomor grid size-11 place-items-center rounded-full bg-white font-bold text-teal ring-2 ring-teal ring-inset">{{ $i + 1 }}</span>
                        <div class="langkah-isi">
                            <h3 class="text-[1.3125rem] leading-[1.2] text-teal">{{ $l['judul'] }}</h3>
                            <p class="mt-2 max-w-[34ch] text-[1.0625rem] leading-[1.6] text-abu">{{ $l['isi'] }}</p>
                            <span class="mt-3.5 inline-block text-[0.9375rem] font-semibold text-tinta">Dilakukan oleh {{ Str::lower($l['siapa']) }}</span>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>
