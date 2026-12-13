<section class="bg-linear-to-b from-biru-tipis from-0% to-krem to-62% pt-22 text-center">
    <div class="mx-auto w-[min(1160px,100%-48px)]">
        <span class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-[15px] font-semibold text-teal ring-1 ring-garis ring-inset">
            <span class="size-2 rounded-full bg-merah" aria-hidden="true"></span>
            Pengadaan kain untuk UMKM kreatif
        </span>

        <h1 class="mx-auto mt-6 max-w-[14ch] text-[clamp(44px,7vw,84px)]">Setiap serat punya daya.</h1>

        <p class="mx-auto mt-5.5 max-w-[58ch] text-[19px] text-abu">
            Stok kain dari satu penyedia sering tidak cukup. SERAYA menggabungkan stok yang cocok dari beberapa penyedia menjadi satu paket pasokan untuk kebutuhan produksimu.
        </p>

        <div class="mt-8.5 flex flex-wrap justify-center gap-3">
            <x-button href="#">Cari material</x-button>
            <x-button href="#" variant="kedua">Tawarkan stok kain</x-button>
        </div>

        {{-- Visual paket pasokan: tumpukan kain + kartu data contoh --}}
        <div class="relative mt-18 grid gap-3.5 sm:block sm:h-[460px]" aria-label="Contoh paket pasokan">
            <div class="absolute inset-x-[12%] top-10 bottom-0 hidden content-end sm:grid" aria-hidden="true">
                <div class="mx-[14%] -mt-7 h-23 rounded-t-[22px] bg-teal-logo shadow-[0_-6px_18px_rgba(34,49,47,.08)]"></div>
                <div class="mx-[8%] -mt-7 h-23 rounded-t-[22px] bg-biru shadow-[0_-6px_18px_rgba(34,49,47,.08)]"></div>
                <div class="motif-kawung mx-[3%] -mt-7 h-23 rounded-t-[22px] shadow-[0_-6px_18px_rgba(34,49,47,.08)]"></div>
                <div class="-mt-7 h-[150px] rounded-t-[22px] bg-teal shadow-[0_-6px_18px_rgba(34,49,47,.08)]"></div>
            </div>

            @php
                $kartu = 'rounded-[18px] bg-white p-5 text-left shadow-[0_18px_40px_-18px_rgba(47,94,107,.45)] ring-1 ring-garis ring-inset sm:absolute sm:w-[250px]';
            @endphp

            <div class="{{ $kartu }} sm:top-[30px] sm:left-[2%]">
                <div class="text-sm font-medium text-abu">Kebutuhan pengrajin</div>
                <div class="mt-1 font-serif text-3xl leading-tight text-teal">10 kg</div>
                <div class="mt-1.5 text-sm text-abu">Kain jeans tebal untuk produksi tas</div>
            </div>

            <div class="{{ $kartu }} sm:top-[70px] sm:right-[2%]">
                <div class="text-sm font-medium text-abu">Penyedia dalam paket</div>
                <div class="mt-1 font-serif text-3xl leading-tight text-teal">3 penyedia</div>
                <div class="mt-1.5 text-sm text-abu">Semua lolos syarat wajib</div>
            </div>

            <div class="{{ $kartu }} sm:bottom-10 sm:left-1/2 sm:w-[min(520px,90%)] sm:-translate-x-1/2">
                <div class="text-sm font-medium text-abu">Paket rekomendasi</div>
                <div class="mt-1 font-serif text-3xl leading-tight text-teal">Terpenuhi 10 dari 10 kg</div>
                <div class="mt-3.5 flex h-3.5 gap-[3px] overflow-hidden rounded-full bg-biru-tipis" role="img" aria-label="Penyedia A 4 kg, penyedia B 3 kg, penyedia C 3 kg">
                    <span class="bar-isi block flex-4 bg-teal"></span>
                    <span class="bar-isi block flex-3 bg-teal-logo [animation-delay:.35s]"></span>
                    <span class="bar-isi block flex-3 bg-merah [animation-delay:.7s]"></span>
                </div>
                <div class="mt-3 flex flex-wrap gap-x-4.5 gap-y-1.5 text-sm text-abu">
                    <span><i class="mr-1.5 inline-block size-2.5 rounded-[3px] bg-teal"></i>Penyedia A, 4 kg</span>
                    <span><i class="mr-1.5 inline-block size-2.5 rounded-[3px] bg-teal-logo"></i>Penyedia B, 3 kg</span>
                    <span><i class="mr-1.5 inline-block size-2.5 rounded-[3px] bg-merah"></i>Penyedia C, 3 kg</span>
                </div>
            </div>
        </div>
    </div>
</section>
