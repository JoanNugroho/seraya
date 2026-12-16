{{--
    Ajakan daftar: dua potong kain yang dijahit jadi satu, kain kepar merah untuk pengrajin
    dan kain lurik untuk penyedia. Jahitan silang di sambungannya tergambar saat section masuk
    layar (CSS scroll-driven, hanya jika browser mendukung dan gerak tidak dikurangi; tanpa itu
    jahitannya langsung tampil lengkap). Di bawahnya pita label kain berisi tiga nilai SERAYA.
    Gaya: resources/css/app.css (bagian "Ajakan daftar"). Tombolnya x-button varian perca,
    jadi benang lilit muncul saat tombol atau kainnya disorot.
--}}
<section class="ajakan relative z-[2] pb-20 sm:pb-28">
    <div class="mx-auto w-[min(1160px,100%-48px)]">
        <div class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_minmax(0,46ch)] lg:items-end lg:gap-12">
            <h2 class="max-w-[14ch] text-[clamp(34px,4.6vw,56px)]">Mulai dari satu kebutuhan.</h2>
            <p class="max-w-[46ch] text-abu lg:pb-2">Tulis kain yang kamu cari, atau tawarkan stok yang kamu punya. Uji coba awal berfokus di Surakarta dan sekitarnya.</p>
        </div>

        <div class="ajakan-sambungan relative mt-10 grid lg:mt-14 lg:grid-cols-2">
            {{-- Pengguna yang sudah login diarahkan ke dashboard oleh middleware guest. --}}
            <div class="ajakan-kain ajakan-kain-merah">
                <h3>Saya mencari kain</h3>
                <p>Tulis spesifikasi, jumlah, dan syarat yang wajib dipenuhi. Sistem menyusun paket dari beberapa penyedia.</p>
                <x-button :href="route('register', ['peran' => 'buyer'])" variant="perca-lurik">Daftar sebagai pengrajin</x-button>
            </div>

            {{-- Jahitan silang teal di sambungan: tegak di layar lebar, mendatar saat kain bertumpuk --}}
            <svg class="ajakan-jahitan ajakan-jahitan-tegak" viewBox="0 0 24 400" preserveAspectRatio="none" aria-hidden="true" focusable="false">
                @foreach (range(16, 354, 26) as $urut => $y)
                    <path pathLength="1" d="M5 {{ $y }}L19 {{ $y + 14 }}M19 {{ $y }}L5 {{ $y + 14 }}" style="--urut: {{ $urut }}" />
                @endforeach
            </svg>
            <svg class="ajakan-jahitan ajakan-jahitan-datar" viewBox="0 0 400 24" preserveAspectRatio="none" aria-hidden="true" focusable="false">
                @foreach (range(16, 354, 26) as $urut => $x)
                    <path pathLength="1" d="M{{ $x }} 5L{{ $x + 14 }} 19M{{ $x + 14 }} 5L{{ $x }} 19" style="--urut: {{ $urut }}" />
                @endforeach
            </svg>

            <div class="ajakan-kain ajakan-kain-lurik">
                <h3>Saya punya stok kain</h3>
                <p>Catat jenis, ukuran, ketebalan, jumlah, dan lokasi. Kamu yang memutuskan berapa yang dilepas.</p>
                <x-button :href="route('register', ['peran' => 'provider'])" variant="perca-merah">Daftar sebagai penyedia</x-button>
            </div>
        </div>

        {{-- Pita label kain (twill tape) yang dijahit di bawah sambungan --}}
        <ul class="ajakan-pita">
            @foreach ($nilai as $n)
                <li>
                    <b>{{ $n['judul'] }}</b>
                    <span>{{ $n['isi'] }}</span>
                </li>
            @endforeach
        </ul>
    </div>
</section>
