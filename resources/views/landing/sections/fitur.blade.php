<section id="fitur" class="relative z-[2] py-20 sm:py-28">
    <div class="mx-auto w-[min(1160px,100%-48px)]">
        <div class="flex flex-wrap items-end justify-between gap-8">
            <h2 class="max-w-[18ch] text-[clamp(32px,4vw,46px)]">Dari mencari kain sampai memesan, <span class="block whitespace-nowrap">di <span class="text-merah-tombol">satu tempat.</span></span></h2>
            <p class="max-w-[58ch] text-abu">Bukan sekadar katalog. SERAYA membandingkan spesifikasi dan stok untukmu, lalu menjelaskan kenapa sebuah paket direkomendasikan.</p>
        </div>

        <div class="mt-12 grid gap-4.5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($fitur as $item)
                <x-landing.feature-card :ikon="$item['ikon']" :judul="$item['judul']" :inti="$item['inti'] ?? false">
                    {{ $item['isi'] }}
                </x-landing.feature-card>
            @endforeach
        </div>
    </div>
</section>
