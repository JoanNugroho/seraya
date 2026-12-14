<section class="relative z-[2] pb-20 sm:pb-28">
    <div class="mx-auto w-[min(1160px,100%-48px)]">
        <div class="grid items-center gap-10 rounded-[28px] bg-teal px-6 py-12 outline-2 outline-dashed -outline-offset-10 outline-white/35 text-white lg:grid-cols-[1.3fr_1fr] lg:px-16 lg:py-18">
            <div>
                <h2 class="max-w-[16ch] text-[clamp(32px,4vw,48px)] text-white">Mulai dari satu kebutuhan.</h2>
                <p class="mt-4 max-w-[46ch] text-white/85">Tulis kain yang kamu cari, atau tawarkan stok yang kamu punya. Uji coba awal berfokus di Surakarta dan sekitarnya.</p>
                <div class="mt-7.5 flex flex-wrap gap-3">
                    {{-- Pengguna yang sudah login diarahkan ke dashboard oleh middleware guest. --}}
                    <x-button :href="route('register', ['peran' => 'buyer'])">Daftar sebagai pengrajin</x-button>
                    <x-button :href="route('register', ['peran' => 'provider'])" variant="garis-terang">Daftar sebagai penyedia</x-button>
                </div>
            </div>
            <div class="grid gap-3">
                @foreach ($nilai as $n)
                    <div class="rounded-2xl bg-krem px-5 py-4 text-tinta">
                        <b class="block text-teal">{{ $n['judul'] }}</b>
                        <span class="text-[15px] text-abu">{{ $n['isi'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
