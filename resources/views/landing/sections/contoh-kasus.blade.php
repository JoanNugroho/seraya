<section class="relative z-[2] pb-20 sm:pb-28">
    <div class="mx-auto w-[min(72.5rem,100%-3rem)]">
        <div class="grid items-center gap-14 rounded-[1.75rem] bg-white px-7 py-10 outline-2 outline-dashed -outline-offset-10 outline-biru lg:grid-cols-[1fr_1.15fr] lg:p-16">
            <div>
                <h2 data-ketik class="max-w-[18ch] text-[clamp(2rem,4vw,2.875rem)]">Butuh 10 kg, tak ada yang punya <span class="kata-muncul text-merah-tombol">10 kg.</span></h2>
                <p class="mt-4 max-w-[58ch] text-[1.0625rem] text-abu">Stok jeans tebal Penyedia A, B, dan C masing-masing sedikit. Digabung, kebutuhanmu terpenuhi.</p>
                <p class="mt-5.5 max-w-[52ch] border-l-3 border-biru pl-3.5 text-[0.9375rem] text-abu">Penyedia D tidak masuk karena jenis kainnya beda. Syarat wajib tidak bisa ditawar.</p>
            </div>

            <div>
                <p class="mb-3 text-right text-sm text-abu">Data contoh</p>
                {{-- Benang merah dari atas daftar menjahit penyedia yang diambil (A, B, C), melewati D, lalu menembus total paket sampai bawah (resources/js/jahit-paket.js).
                     Kotak total diberi pl-16 supaya teksnya tidak tertimpa benang. --}}
                <div data-jahit-paket class="relative">
                <svg data-jahit-svg class="pointer-events-none absolute inset-0 z-10 size-full overflow-visible" aria-hidden="true" focusable="false">
                    <path data-jahit-jalur class="jahit-paket-jalur" fill="none" />
                    <path data-jahit-isi class="jahit-paket-isi" fill="none" />
                    <g data-jahit-jarum class="benang-jarum" data-sembunyi>
                        <path d="M-18 0 H9" />
                        <ellipse cx="-12" cy="0" rx="3.4" ry="1.7" />
                    </g>
                </svg>
                <ul class="grid gap-3">
                    @foreach ($penyedia as $p)
                        @php $ditolak = $p['diambil'] === 0; @endphp
                        <li data-jahit-penyedia data-kg="{{ $p['diambil'] }}" @class([
                            'grid grid-cols-[2.75rem_1fr_auto] items-center gap-4 rounded-[0.875rem] px-4.5 py-4',
                            'bg-krem' => ! $ditolak,
                            'outline-[1.5px] -outline-offset-[1.5px] outline-dashed outline-[#C9D6D8]' => $ditolak,
                        ])>
                            {{-- Kancing sederhana seperti nomor di "Cara kerjanya": empat lubang jahit, terisi merah saat dijahit benang --}}
                            <span data-jahit-simpul class="jahit-paket-simpul grid size-11 place-items-center rounded-full font-bold ring-2 ring-inset">{{ $p['kode'] }}</span>
                            <div>
                                <div class="font-semibold">{{ $p['material'] }}</div>
                                <div class="text-[0.9375rem] text-abu">Stok {{ $p['stok'] }} kg</div>
                            </div>
                            @if ($ditolak)
                                <div data-jahit-alasan class="text-right text-[0.9375rem] font-bold text-merah-tombol">{{ $p['alasan'] }}</div>
                            @else
                                <div class="text-right text-[1.0625rem] font-bold text-teal">
                                    {{ $p['diambil'] }} kg
                                    <small class="block text-[0.8125rem] font-medium text-abu">
                                        {{ $p['diambil'] === $p['stok'] ? 'diambil semua' : 'sisa '.($p['stok'] - $p['diambil']).' kg' }}
                                    </small>
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
                <div data-jahit-akhir class="jahit-paket-total mt-4 flex items-center justify-between rounded-[0.875rem] bg-biru py-4.5 pr-5 pl-16 font-bold text-teal">
                    <span>Total paket</span>
                    @php $totalPaket = collect($penyedia)->sum('diambil').' kg dari '.collect($penyedia)->where('diambil', '>', 0)->count().' penyedia'; @endphp
                    {{-- Angka yang dianimasikan hanya untuk mata; pembaca layar membaca versi sr-only yang tetap --}}
                    <span data-jahit-angka aria-hidden="true">{{ $totalPaket }}</span>
                    <span class="sr-only">{{ $totalPaket }}</span>
                </div>
                </div>
            </div>
        </div>
    </div>
</section>
