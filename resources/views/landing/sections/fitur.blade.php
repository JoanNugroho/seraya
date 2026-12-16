<section id="fitur" class="relative z-[2] py-20 sm:py-28">
    <div class="mx-auto w-[min(72.5rem,100%-3rem)]">
        <h2 class="max-w-[18ch] text-[clamp(2rem,4vw,2.875rem)]">Dari mencari kain sampai memesan, <span class="block whitespace-nowrap">di <span class="kata-muncul text-merah-tombol">satu tempat.</span></span></h2>

        <div class="relative z-[1] mt-12 grid gap-4.5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($fitur as $item)
                <x-landing.feature-card :ikon="$item['ikon']" :judul="$item['judul']" :inti="$item['inti'] ?? false" :poin="$item['poin'] ?? []">
                    {{ $item['isi'] }}
                </x-landing.feature-card>
            @endforeach
        </div>
    </div>
</section>
