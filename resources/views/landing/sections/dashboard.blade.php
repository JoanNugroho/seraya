<section class="relative z-[2] pb-20 text-center sm:pb-28">
    <div class="mx-auto w-[min(1160px,100%-48px)]">
        <h2 class="mx-auto max-w-[18ch] text-[clamp(32px,4vw,46px)]">Bandingkan <span class="kata-muncul text-merah-tombol">paket,</span> lihat alasannya.</h2>
        <p class="mx-auto mt-4 max-w-[58ch] text-abu">Setiap paket menunjukkan jumlah dari tiap penyedia, seberapa cocok materialnya, dan peringatan kalau kebutuhan baru terpenuhi sebagian.</p>

        <div class="mt-13 overflow-hidden rounded-[28px] bg-white text-left shadow-[0_40px_80px_-40px_rgba(47,94,107,.45)] ring-1 ring-garis ring-inset">
            <div class="flex items-center justify-between border-b border-garis px-5.5 py-3.5 text-sm text-abu">
                <div class="flex gap-1.5" aria-hidden="true"><i class="size-2.5 rounded-full bg-garis"></i><i class="size-2.5 rounded-full bg-garis"></i><i class="size-2.5 rounded-full bg-garis"></i></div>
                <span>Dashboard pengrajin</span>
                <span class="rounded-full bg-biru-tipis px-2.5 py-1 text-[13px] font-semibold text-teal">Data contoh</span>
            </div>

            <div class="grid min-h-[520px] lg:grid-cols-[220px_1fr]">
                <nav class="hidden border-r border-garis bg-krem px-3.5 py-5.5 lg:block" aria-label="Menu dashboard (contoh)">
                    @foreach (['Beranda', 'Kebutuhan saya', 'Paket rekomendasi', 'Marketplace', 'Permintaan'] as $menu)
                        <a href="#" @if ($menu === 'Paket rekomendasi') aria-current="page" @endif
                           @class(['block rounded-[10px] px-3.5 py-2.5 text-[15px] no-underline', 'bg-biru font-bold text-teal' => $menu === 'Paket rekomendasi', 'font-medium text-tinta' => $menu !== 'Paket rekomendasi'])>{{ $menu }}</a>
                    @endforeach
                </nav>

                <div class="px-4.5 py-5.5 sm:px-8 sm:py-7">
                    <div class="flex flex-wrap items-start justify-between gap-5 border-b border-garis pb-5.5">
                        <div>
                            <h3 class="text-[26px]">Jeans tebal, {{ $kebutuhanKg }} kg</h3>
                            <p class="mt-1.5 text-[15px] text-abu">Untuk produksi 40 tas selempang</p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                @foreach ($syarat as $s)
                                    <span @class([
                                        'rounded-lg px-2.5 py-1 text-[13px] font-semibold',
                                        'bg-biru-tipis text-teal' => $s['wajib'],
                                        'bg-krem text-abu ring-1 ring-garis ring-inset' => ! $s['wajib'],
                                    ])>{{ $s['label'] }}</span>
                                @endforeach
                            </div>
                        </div>
                        <span class="rounded-full bg-biru-tipis px-2.5 py-1 text-[13px] font-semibold text-teal">{{ count($paket) }} paket ditemukan</span>
                    </div>

                    <div class="mt-5.5 grid gap-4 lg:grid-cols-3">
                        @foreach ($paket as $p)
                            @php $penuh = $p['total'] >= $kebutuhanKg; @endphp
                            <article @class([
                                'flex flex-col gap-3 rounded-2xl p-5',
                                'ring-2 ring-teal ring-inset' => $p['utama'] ?? false,
                                'ring-1 ring-garis ring-inset' => ! ($p['utama'] ?? false),
                            ])>
                                <div class="flex items-center justify-between font-bold text-teal">
                                    {{ $p['nama'] }}
                                    <span @class(['rounded-full px-2.5 py-1 text-xs font-bold', 'bg-teal text-white' => $penuh, 'bg-[#FDECEA] text-merah-tombol' => ! $penuh])>{{ $penuh ? 'Terpenuhi' : 'Sebagian' }}</span>
                                </div>
                                <div class="font-serif text-3xl leading-none text-tinta">{{ $p['total'] }} kg <small class="font-sans text-sm text-abu">dari {{ $kebutuhanKg }} kg</small></div>
                                <ul class="grid gap-1.5 text-sm">
                                    @foreach ($p['isi'] as $nama => $kg)
                                        <li class="flex justify-between"><span>{{ $nama }}</span><b>{{ $kg }} kg</b></li>
                                    @endforeach
                                </ul>
                                <p class="rounded-[10px] bg-krem px-3 py-2.5 text-sm text-abu">{{ $p['alasan'] }}</p>
                                <x-button href="#" size="sm" :variant="($p['utama'] ?? false) ? 'utama' : 'kedua'" class="mt-auto">
                                    {{ ($p['utama'] ?? false) ? 'Pilih paket ini' : 'Lihat rincian' }}
                                </x-button>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
