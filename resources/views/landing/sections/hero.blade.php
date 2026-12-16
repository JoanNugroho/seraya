{{--
    Hero: susunannya mengikuti video referensi (judul besar dengan dua stiker,
    deretan kartu yang dikipas, lalu "pijakan" di bawahnya). Pijakannya di sini
    adalah gulungan kain 3D (resources/js/kain-gulung.js) yang terbentang ke
    bawah halaman saat di-scroll.
--}}
<section class="relative z-[2] overflow-x-clip pt-40 pb-10 text-center sm:pt-48">
    {{-- Kancing yang melayang pelan, pengganti kupu-kupu di video --}}
    <div class="pointer-events-none absolute inset-x-0 top-24 bottom-0" aria-hidden="true">
    @foreach ([
        // posisi, ukuran, warna, jumlah lubang, durasi, arah, sembunyi di layar kecil
        ['top-[30%] left-[8%]', 'size-9', 'text-merah', 4, '9s', 'normal', true],
        ['top-[6%] right-[7%]', 'size-7', 'text-teal', 2, '11s', 'reverse', true],
        ['top-[12%] left-[16%]', 'size-5', 'text-teal-logo', 2, '8s', 'normal', true],
        ['top-[46%] right-[11%]', 'size-10', 'text-merah-tombol', 4, '12s', 'reverse', true],
        ['top-[58%] left-[4%]', 'size-6', 'text-teal', 4, '10s', 'normal', true],
        ['top-[13%] right-[26%]', 'size-4', 'text-merah', 2, '7s', 'reverse', true],
        ['top-[70%] right-[4%]', 'size-7', 'text-teal-logo', 4, '13s', 'normal', true],
        ['top-[3%] left-[38%]', 'size-4', 'text-merah', 4, '9.5s', 'reverse', true],
        ['top-[40%] left-[20%]', 'size-5', 'text-merah-tombol', 2, '11.5s', 'normal', true],
        ['top-[4%] left-[5%]', 'size-6', 'text-teal-logo', 4, '10.5s', 'reverse', false],
        ['top-[34%] right-[3%]', 'size-5', 'text-merah', 2, '8.5s', 'normal', false],
    ] as [$posisi, $ukuran, $warna, $lubang, $durasi, $arah, $hanyaLebar])
        <svg class="kancing-melayang absolute {{ $posisi }} {{ $ukuran }} {{ $warna }} {{ $hanyaLebar ? 'hidden md:block' : '' }}"
             style="animation-duration: {{ $durasi }}; animation-direction: {{ $arah }}; animation-delay: -{{ $loop->index * 1.3 }}s"
             viewBox="0 0 40 40" aria-hidden="true">
            <circle cx="20" cy="20" r="18" fill="currentColor"/>
            <circle cx="20" cy="20" r="13" fill="none" stroke="#fff" stroke-opacity=".32" stroke-width="1.5"/>
            <g fill="#fff" fill-opacity=".85">
                @if ($lubang === 4)
                    <circle cx="15.5" cy="15.5" r="2.2"/><circle cx="24.5" cy="15.5" r="2.2"/><circle cx="15.5" cy="24.5" r="2.2"/><circle cx="24.5" cy="24.5" r="2.2"/>
                @else
                    <circle cx="16" cy="20" r="2.4"/><circle cx="24" cy="20" r="2.4"/>
                @endif
            </g>
        </svg>
    @endforeach
    </div>

    <div class="mx-auto w-[min(72.5rem,100%-3rem)]">
        <h1 data-stiker-mencar class="relative mx-auto w-fit max-w-full">
            {{-- Kecil lawan besar: stiker kecil menempel di sudut judul besar (desktop); di layar kecil bertumpuk --}}
            <span data-arah="-1" class="stiker stiker-perca perca-merah muncul-stiker relative z-[1] text-[clamp(1rem,2.5vw,1.75rem)] [--putar:-5deg] lg:absolute lg:-top-[.75em] lg:-left-[.9em]"><x-kain-perca jenis="merah" bentuk="stiker" />Serat kecil</span>
            <span class="muncul-naik mt-2 block text-[clamp(2.625rem,13vw,9rem)] leading-[.95] whitespace-nowrap lg:mt-0">Daya besar</span>
            <span data-arah="1" class="stiker stiker-perca perca-denim muncul-stiker relative z-[1] mt-3 text-[clamp(1rem,2.5vw,1.75rem)] [--putar:3deg] [animation-delay:.55s] lg:absolute lg:-right-[.8em] lg:-bottom-[.5em] lg:mt-0"><x-kain-perca jenis="denim" bentuk="stiker" />bersama!</span>
        </h1>

        <p class="muncul-naik mx-auto mt-6 max-w-[46ch] text-[1.1875rem] text-abu [animation-delay:.75s]">
            Satu serat mudah putus, banyak serat jadi kuat. SERAYA menyatukan stok kain dari banyak penyedia untuk usahamu.
        </p>

        <div class="muncul-naik mt-8 flex flex-wrap justify-center gap-x-6 gap-y-4 [animation-delay:.9s]">
            {{-- Katalog butuh login: tamu diarahkan ke Masuk, lalu kembali ke katalog. --}}
            <x-button :href="route('marketplace.index')" variant="perca-merah">Cari material</x-button>
            @php
                $tawarkan = match (true) {
                    auth()->guest() => route('register', ['peran' => 'provider']),
                    auth()->user()->isRole(\App\Enums\UserRole::Provider) => route('provider.offers.create'),
                    default => route('dashboard'),
                };
            @endphp
            <x-button :href="$tawarkan" variant="perca-lurik">Tawarkan material</x-button>
        </div>

        {{-- Potongan contoh kain (tanpa bingkai) yang dikipas di atas gulungan --}}
        <div class="relative mx-auto mt-10 h-[11.875rem] w-[min(40rem,100%)] sm:h-[14.375rem]">
            @foreach ([
                ['kelas' => 'kain-denim', 'nama' => 'Jeans tebal', 'x' => '-150%', 'y' => '1.625rem', 'r' => '-11deg'],
                ['kelas' => 'kain-lurik', 'nama' => 'Lurik', 'x' => '-52%', 'y' => '0.25rem', 'r' => '-3.5deg'],
                ['kelas' => 'motif-kawung', 'nama' => 'Katun kawung', 'x' => '48%', 'y' => '0.375rem', 'r' => '4deg'],
                ['kelas' => 'kain-kanvas', 'nama' => 'Kanvas', 'x' => '146%', 'y' => '1.75rem', 'r' => '11deg'],
            ] as $i => $k)
                <figure class="kartu-kipas absolute bottom-0 left-1/2 w-[clamp(4.875rem,21vw,8.625rem)]"
                        style="--x: {{ $k['x'] }}; --y: {{ $k['y'] }}; --r: {{ $k['r'] }}; animation-delay: {{ .95 + $i * .08 }}s">
                    <div class="potongan-kain {{ $k['kelas'] }} aspect-[4/5]"></div>
                    <figcaption class="mt-2 text-[0.6875rem] font-semibold whitespace-nowrap text-teal sm:text-sm">{{ $k['nama'] }}</figcaption>
                </figure>
            @endforeach

            <div class="penanda penanda-kiri muncul-naik absolute top-0 left-0 hidden -translate-x-[62%] items-end gap-1 lg:flex [animation-delay:1.35s]">
                <span class="stiker-kecil -rotate-6">Stok sisa produksi</span>
                <svg class="mb-[-1.375rem] h-10 w-12 text-teal" viewBox="0 0 48 40" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6c14 0 26 6 32 26"/><path d="m29 27 7 6 4-9"/></svg>
            </div>
            <div class="penanda penanda-kanan muncul-naik absolute right-0 bottom-14 hidden translate-x-[92%] flex-row-reverse items-start gap-1 lg:flex [animation-delay:1.45s]">
                <span class="stiker-kecil rotate-3">Dari banyak penyedia</span>
                <svg class="mt-[-1.625rem] h-10 w-12 -scale-x-100 text-teal" viewBox="0 0 48 40" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 34c14 0 26-6 32-26"/><path d="m29 13 7-6 4 9"/></svg>
            </div>
        </div>

        {{-- Titik awal gulungan. Fallback statis (tanpa WebGL / reduced motion) digambar dengan CSS. --}}
        <div data-kain-anchor class="relative mt-6 sm:mt-8 h-[var(--gulung-d)] [--gulung-d:6rem] sm:[--gulung-d:7.5rem]">
            <div class="gulungan-statis absolute inset-y-0 left-1/2 w-[var(--kain-w)] -translate-x-1/2" aria-hidden="true"></div>
        </div>
    </div>
</section>
