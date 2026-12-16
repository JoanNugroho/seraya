{{--
    Ajakan daftar: dua potong kain yang dijahit jadi satu, kain kepar merah untuk pengrajin
    dan kain lurik untuk penyedia. Di layar lebar, di atas kain penyedia ada mesin jahit besar yang terus menjahit
    kain merah lebar; kain itu mengalir ke bawah di belakang kain penyedia sampai menyatu dengan gulungan kain di bawah halaman
    (gerak berulang, berhenti kalau gerak dikurangi).
    Di layar kecil kain bertumpuk dengan jahitan silang mendatar. Di bawahnya pita label kain berisi tiga nilai SERAYA.
    Gaya: resources/css/app.css (bagian "Ajakan daftar"). Tombolnya x-button varian perca,
    jadi benang lilit muncul saat tombol atau kainnya disorot.
--}}
<section class="ajakan relative z-[2] pb-20 sm:pb-28">
    <div class="mx-auto w-[min(72.5rem,100%-3rem)]">
        <h2 class="max-w-[14ch] text-[clamp(2.125rem,4.6vw,3.5rem)]">Mulai dari <span class="kata-muncul text-merah-tombol">satu</span> kebutuhan.</h2>

        <div class="ajakan-sambungan relative mt-10 grid lg:mt-24 lg:grid-cols-2 lg:gap-6">
            {{-- Pengguna yang sudah login diarahkan ke dashboard oleh middleware guest. --}}
            <div class="ajakan-kain ajakan-kain-merah">
                <h3>Saya mencari kain</h3>
                <p>Tulis spesifikasi, jumlah, dan syarat yang wajib dipenuhi. Sistem menyusun paket dari beberapa penyedia.</p>
                <x-button :href="route('register', ['peran' => 'buyer'])" variant="perca-lurik">Daftar sebagai pengrajin</x-button>
            </div>

            {{-- Jahitan silang mendatar di sambungan saat kain bertumpuk (layar kecil) --}}
            <svg class="ajakan-jahitan ajakan-jahitan-datar" viewBox="0 0 400 24" preserveAspectRatio="none" aria-hidden="true" focusable="false">
                @foreach (range(16, 354, 26) as $urut => $x)
                    <path pathLength="1" d="M{{ $x }} 5L{{ $x + 14 }} 19M{{ $x + 14 }} 5L{{ $x }} 19" style="--urut: {{ $urut }}" />
                @endforeach
            </svg>

            <div class="ajakan-kanan">
                {{-- Mesin jahit besar di atas kain penyedia (layar lebar): jarum naik-turun, kain merah lebar terus mengalir ke bawah --}}
                <div class="ajakan-mesin" aria-hidden="true">
                    <svg class="mesin-jahit" viewBox="0 0 160 124" focusable="false">
                        <rect class="mj-logam" x="26" y="96" width="32" height="4" rx="1" />
                        <rect class="mj-badan" x="8" y="98" width="144" height="18" rx="6" />
                        <rect class="mj-badan" x="110" y="34" width="32" height="70" rx="9" />
                        <rect class="mj-badan" x="26" y="20" width="118" height="28" rx="13" />
                        <rect class="mj-badan" x="24" y="20" width="36" height="52" rx="9" />
                        <path class="mj-garis" d="M42 31 H128" />
                        <path class="mj-utas" d="M92 10 C72 6 52 10 44 26" />
                        <path class="mj-logam-garis" d="M92 6 V1" />
                        <rect class="mj-benang" x="84" y="6" width="16" height="14" rx="3" />
                        <g class="mj-roda">
                            <circle class="mj-roda-luar" cx="146" cy="46" r="15" />
                            <path class="mj-roda-jari" d="M146 33 V59 M133 46 H159" />
                            <circle class="mj-roda-poros" cx="146" cy="46" r="4.5" />
                        </g>
                        <g class="mj-jarum">
                            <rect class="mj-logam" x="38" y="70" width="8" height="14" rx="2" />
                            <path class="mj-jarum-garis" d="M42 84 V99" />
                        </g>
                        <rect class="mj-logam" x="33" y="92" width="18" height="5" rx="2" />
                    </svg>
                    {{-- Kain terus turun melewati pita sampai menyatu dengan gulungan kain besar di bawah halaman (panjangnya diatur resources/js/mesin-jahit.js) --}}
                    <span class="mesin-kain"></span>
                </div>

                <div class="ajakan-kain ajakan-kain-lurik">
                    <h3>Saya punya stok kain</h3>
                    <p>Catat jenis, ukuran, ketebalan, jumlah, dan lokasi. Kamu yang memutuskan berapa yang dilepas.</p>
                    <x-button :href="route('register', ['peran' => 'provider'])" variant="perca-merah">Daftar sebagai penyedia</x-button>
                </div>
            </div>
        </div>

        {{-- Pita label kain (twill tape) yang dijahit di bawah sambungan --}}
        <ul class="ajakan-pita">
            @foreach ($nilai as $n)
                <li>
                    {{-- Kancing berjahit silang sebagai penanda, bukan ikon --}}
                    <span class="pita-kancing" aria-hidden="true"></span>
                    <span class="pita-teks">
                        <b>{{ $n['judul'] }}</b>
                        <span>{{ $n['isi'] }}</span>
                    </span>
                </li>
            @endforeach
        </ul>
    </div>
</section>
