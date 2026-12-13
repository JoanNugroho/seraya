<section class="relative z-[2] pb-20 sm:pb-28">
    <div class="mx-auto w-[min(1160px,100%-48px)]">
        <div class="grid items-center gap-14 rounded-[28px] bg-white px-7 py-10 outline-2 outline-dashed -outline-offset-10 outline-biru lg:grid-cols-[1fr_1.15fr] lg:p-16">
            <div>
                <h2 class="max-w-[18ch] text-[clamp(32px,4vw,46px)]">Butuh 10 kg, tapi tak ada yang punya 10 kg.</h2>
                <p class="mt-4 max-w-[58ch] text-[17px] text-abu">Penyedia A, B, dan C masing-masing hanya punya sedikit stok jeans tebal. Sendiri-sendiri tidak cukup. Digabung, kebutuhanmu terpenuhi.</p>
                <p class="mt-5.5 max-w-[52ch] border-l-3 border-biru pl-3.5 text-[15px] text-abu">Penyedia D tidak dimasukkan karena jenis kainnya berbeda. Syarat wajib tidak bisa ditukar dengan skor tinggi di atribut lain.</p>
            </div>

            <div>
                <ul class="grid gap-3">
                    @foreach ($penyedia as $p)
                        @php $ditolak = $p['diambil'] === 0; @endphp
                        <li @class([
                            'grid grid-cols-[44px_1fr_auto] items-center gap-4 rounded-[14px] px-4.5 py-4',
                            'bg-krem' => ! $ditolak,
                            'outline-[1.5px] -outline-offset-[1.5px] outline-dashed outline-[#C9D6D8]' => $ditolak,
                        ])>
                            <span @class(['grid size-11 place-items-center rounded-full font-bold text-white', 'bg-teal' => ! $ditolak, 'bg-abu' => $ditolak])>{{ $p['kode'] }}</span>
                            <div>
                                <div class="font-semibold">{{ $p['material'] }}</div>
                                <div class="text-[15px] text-abu">Stok {{ $p['stok'] }} kg</div>
                            </div>
                            @if ($ditolak)
                                <div class="text-right text-[15px] font-bold text-merah-tombol">{{ $p['alasan'] }}</div>
                            @else
                                <div class="text-right text-[17px] font-bold text-teal">
                                    {{ $p['diambil'] }} kg
                                    <small class="block text-[13px] font-medium text-abu">
                                        {{ $p['diambil'] === $p['stok'] ? 'diambil semua' : 'sisa '.($p['stok'] - $p['diambil']).' kg' }}
                                    </small>
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
                <div class="mt-4 flex items-center justify-between rounded-[14px] bg-biru px-5 py-4.5 font-bold text-teal">
                    <span>Total paket</span>
                    <span>{{ collect($penyedia)->sum('diambil') }} kg dari {{ collect($penyedia)->where('diambil', '>', 0)->count() }} penyedia</span>
                </div>
            </div>
        </div>
    </div>
</section>
