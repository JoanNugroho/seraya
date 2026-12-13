@php
    $poin = 'relative pl-7.5 before:absolute before:top-[9px] before:left-0 before:size-3.5 before:rounded before:bg-biru before:shadow-[inset_0_0_0_3px_var(--color-teal-logo)]';
@endphp

<section class="relative z-[2] pb-20 sm:pb-28">
    <div class="mx-auto grid w-[min(1160px,100%-48px)] gap-28">
        <div id="penyedia" class="grid items-center gap-12 lg:grid-cols-2 lg:gap-18">
            <div class="grid min-h-[380px] place-items-center rounded-[28px] bg-biru p-6 sm:p-10">
                <div class="grid">
                    <div class="w-[min(360px,100%)] rounded-[18px] bg-white p-5.5 shadow-[0_24px_50px_-24px_rgba(34,49,47,.4)]">
                        <div class="font-bold text-teal">Kain kanvas sisa produksi</div>
                        <div class="mt-1 text-sm text-abu">6 kg, ketebalan sedang, Surakarta</div>
                        <div class="mt-3.5 flex items-center justify-between rounded-[10px] bg-biru-tipis px-3 py-2.5 text-sm font-semibold text-teal"><span>Permintaan baru</span><span>2 kg</span></div>
                    </div>
                    <div class="mt-3.5 w-[min(360px,100%)] rounded-[18px] bg-white p-5.5 shadow-[0_24px_50px_-24px_rgba(34,49,47,.4)] sm:-mt-4.5 sm:ml-15">
                        <div class="font-bold text-teal">Kebutuhan pasar minggu ini</div>
                        <div class="mt-1 text-sm text-abu">Kanvas dan jeans paling banyak dicari</div>
                    </div>
                </div>
            </div>
            <div>
                <h2 class="max-w-[18ch] text-[clamp(32px,4vw,46px)]">Stok sisa jadi peluang baru.</h2>
                <p class="mt-4 max-w-[58ch] text-abu">Penjahit dan konveksi sering menyimpan kain sisa yang masih layak pakai. Di SERAYA, stok itu bisa ditemukan oleh pengrajin yang memang membutuhkannya.</p>
                <ul class="mt-6 grid gap-3.5">
                    <li class="{{ $poin }}">Catat stok sekali, perbarui kapan saja.</li>
                    <li class="{{ $poin }}">Terima permintaan dan putuskan sendiri jumlah yang dilepas.</li>
                    <li class="{{ $poin }}">Lihat jenis kain yang sedang banyak dicari.</li>
                </ul>
            </div>
        </div>

        <div id="dampak" class="grid items-center gap-12 lg:grid-cols-2 lg:gap-18">
            <div class="grid min-h-[380px] place-items-center rounded-[28px] bg-teal p-6 sm:p-10 lg:order-2">
                <div class="grid w-[min(380px,100%)] gap-3.5">
                    <div class="rounded-2xl bg-white/10 px-5 py-4.5 text-white ring-1 ring-white/20 ring-inset">
                        <div class="font-serif text-[34px] leading-tight">10 kg</div>
                        <div class="text-sm text-white/85">kain diterima pengrajin</div>
                    </div>
                    <div class="rounded-2xl bg-white/10 px-5 py-4.5 text-white ring-1 ring-white/20 ring-inset">
                        <div class="font-serif text-[34px] leading-tight">3 penyedia</div>
                        <div class="text-sm text-white/85">ikut memasok satu kebutuhan</div>
                    </div>
                    <p class="text-[13px] text-white/75">Contoh tampilan Circular Impact Tracker. Angka hanya tercatat setelah serah terima dan pemanfaatan dikonfirmasi.</p>
                </div>
            </div>
            <div>
                <h2 class="max-w-[18ch] text-[clamp(32px,4vw,46px)]">Dampak yang tercatat, bukan sekadar klaim.</h2>
                <p class="mt-4 max-w-[58ch] text-abu">Circular Impact Tracker mencatat material yang benar-benar sudah diserahterimakan dan dimanfaatkan kembali, berdasarkan konfirmasi pengguna.</p>
                <ul class="mt-6 grid gap-3.5">
                    <li class="{{ $poin }}">Berat material yang diterima dan digunakan ulang.</li>
                    <li class="{{ $poin }}">Jumlah kebutuhan yang terpenuhi lewat paket gabungan.</li>
                    <li class="{{ $poin }}">Mendukung SDG 8 dan SDG 12.</li>
                </ul>
            </div>
        </div>
    </div>
</section>
