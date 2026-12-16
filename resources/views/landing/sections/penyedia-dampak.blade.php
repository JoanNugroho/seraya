<section class="relative z-[2] pb-20 sm:pb-28">
    <div class="mx-auto grid w-[min(72.5rem,100%-3rem)] gap-28">
        <div id="penyedia" class="grid items-center gap-12 lg:grid-cols-2 lg:gap-18">
            <div>
                <h2 class="max-w-[18ch] text-[clamp(2rem,4vw,2.875rem)] text-balance">Stok sisa jadi <span class="kata-muncul text-merah-tombol">pemasukan.</span></h2>
                <p class="mt-4 max-w-[58ch] text-pretty text-abu">Penjahit dan konveksi sering menyimpan kain sisa yang masih layak pakai. Di SERAYA, stok itu bisa kamu jual ke pengrajin yang memang membutuhkannya.</p>
                <ul class="poin-jahit mt-6 grid gap-3.5 text-pretty">
                    <li>Catat stok dan harganya sekali, perbarui kapan saja.</li>
                    <li>Terima permintaan dan putuskan sendiri jumlah yang dilepas.</li>
                    <li>Lihat jenis kain yang sedang banyak dicari.</li>
                </ul>
                {{-- Label dan tujuan sama dengan tombol penyedia di section ajakan --}}
                <x-button :href="route('register', ['peran' => 'provider'])" variant="perca-merah" class="mt-9">Daftar sebagai penyedia</x-button>
            </div>
            {{-- Potongan kain kanvas: label gantung stok di atasnya, pita meteran berisi kain yang sedang dicari (gaya di app.css, "Untuk penyedia dan dampak").
                 Kain digunting: tepi gerigi gunting zigzag, sudut kiri atas terpotong, dan gunting yang memotong melingkari kotak saat di-scroll. --}}
            <div class="potong-wadah lg:order-first">
            <div class="gerigi-atas-bawah">
            <div class="kain-potong kain-kanvas kain-gunting grid min-h-[21.25rem] place-items-center gap-8 px-6 pt-24 pb-20 sm:px-14 lg:min-h-[26.25rem]">
                {{-- Jalur gunting melingkari kotak: putus-putus = belum digunting, garis krem = sudah --}}
                <svg class="jalur-potong" aria-hidden="true" focusable="false">
                    <rect class="jalur-sisa" width="100%" height="100%" rx="22" pathLength="100" />
                    <rect class="jalur-terpotong" width="100%" height="100%" rx="22" pathLength="100" />
                </svg>
                <p class="absolute top-13 right-13 text-sm text-teal">Data contoh</p>
                <div class="label-gantung">
                    <svg class="label-tali" viewBox="0 0 160 60" aria-hidden="true" focusable="false"><path d="M158 40 C 112 44, 70 2, 2 12" /></svg>
                    <div class="label-badan">
                        <p class="font-serif text-[1.625rem] leading-tight text-balance text-teal">Kain kanvas sisa produksi</p>
                        <p class="mt-1.5 text-[0.9375rem] text-abu">6 kg, ketebalan sedang, Surakarta</p>
                        <p class="label-tambalan">Permintaan baru <b>2 kg</b></p>
                    </div>
                </div>
                <p class="pita-meteran">Paling dicari minggu ini: kanvas dan jeans</p>
            </div>
            </div>
                {{-- Sudut kain yang baru digunting, tergeletak di dekatnya --}}
                <span class="perca-sudut" aria-hidden="true"><span class="kain-kanvas"></span></span>
                <svg class="gunting" viewBox="0 0 200 100" aria-hidden="true" focusable="false">
                    <defs>
                        <g id="separuh-gunting">
                            <path class="gunting-bilah" d="M6 -4.5 L-84 -3.5 Q-95 -1 -86 2.5 L6 5 Z" />
                            <path class="gunting-gagang-isi" d="M4 -4.5 C20 -5.5 31 -2 39 5 L34 10 C26 5 18 5 4 5 Z" />
                            <ellipse class="gunting-gagang" cx="60" cy="13" rx="21" ry="12.5" />
                        </g>
                    </defs>
                    <g transform="translate(100 50)">
                        <g class="gunting-b"><use href="#separuh-gunting" transform="scale(1 -1)" /></g>
                        <g class="gunting-a"><use href="#separuh-gunting" /></g>
                        <circle class="gunting-baut" r="4.5" />
                    </g>
                </svg>
            </div>
        </div>

        {{-- Dampak sengaja berbeda dari baris penyedia: satu pita kain kepar teal berisi teks dan nota, bukan panel + kolom teks --}}
        <div id="dampak" class="kain-potong kain-kepar-teal grid items-center gap-12 px-7 py-14 sm:px-12 lg:grid-cols-[1.15fr_1fr] lg:gap-16 lg:p-16">
            <div>
                <h2 class="max-w-[18ch] text-[clamp(2rem,4vw,2.875rem)] text-balance text-krem"><span class="kata-muncul kata-tambalan">Dampak</span> dihitung dari kain yang <span class="whitespace-nowrap">benar-benar</span> dipakai.</h2>
                <p class="mt-4 max-w-[52ch] text-pretty text-krem/85">Pencatat dampak SERAYA (Circular Impact Tracker) baru menghitung kain setelah penerima mengonfirmasi serah terima dan pemakaiannya.</p>
                <ul class="poin-jahit mt-6 grid gap-3.5 text-pretty text-krem">
                    <li>Berat kain yang diterima dan dipakai ulang.</li>
                    <li>Kebutuhan yang terpenuhi lewat paket gabungan.</li>
                </ul>
                <p class="mt-7 max-w-[52ch] text-[0.9375rem] text-pretty text-krem/85">Sejalan dengan SDG 8 (pekerjaan layak dan pertumbuhan ekonomi) dan SDG 12 (konsumsi dan produksi yang bertanggung jawab).</p>
            </div>
            {{-- Nota serah terima: angka baru dicap "Tercatat" setelah dua konfirmasi.
                 Meteran jahit melingkari nota: terhampar saat di-scroll turun, tergulung saat di-scroll naik (resources/js/meteran-nota.js) --}}
            <div class="meteran-wadah w-[min(22.5rem,100%)] justify-self-center">
            <svg class="meteran-lingkar" aria-hidden="true" focusable="false">
                <defs>
                    <mask id="meteran-terhampar" maskUnits="userSpaceOnUse">
                        <path class="meteran-jalur meteran-buka" pathLength="100" />
                    </mask>
                </defs>
                <g mask="url(#meteran-terhampar)">
                    <path class="meteran-jalur meteran-pita" />
                    <path class="meteran-jalur meteran-garis-kecil" />
                    <path class="meteran-jalur meteran-garis-besar" />
                </g>
            </svg>
            <span class="meteran-gulungan" aria-hidden="true"></span>
            <div class="nota-bayang">
                <div class="nota">
                    <div class="flex justify-between gap-4 text-sm text-abu"><span>Nota serah terima</span><span>Data contoh</span></div>
                    <p class="mt-4 font-serif text-[2.75rem] leading-none text-teal">10 kg</p>
                    <p class="mt-1.5 text-[0.9375rem] text-abu">kain diterima pengrajin, dari 3 penyedia</p>
                    <dl class="nota-baris mt-5">
                        <div><dt>Serah terima</dt><dd>dikonfirmasi</dd></div>
                        <div><dt>Kain dipakai ulang</dt><dd>dikonfirmasi</dd></div>
                    </dl>
                    <p class="nota-cap">Tercatat</p>
                </div>
            </div>
            </div>
        </div>
    </div>
</section>
