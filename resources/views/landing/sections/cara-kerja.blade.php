<section id="cara-kerja" class="relative z-[2] pb-20 sm:pb-28">
    <div class="mx-auto w-[min(1160px,100%-48px)]">
        <h2 class="text-[clamp(32px,4vw,46px)]">Cara kerjanya</h2>

        <ol class="mt-13 grid gap-y-12 border-t-2 border-dashed border-teal-logo sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($langkah as $i => $l)
                <li class="pt-0 pr-6">
                    <span class="-mt-5 grid size-10 place-items-center rounded-full bg-white font-bold text-teal ring-2 ring-teal ring-inset">{{ $i + 1 }}</span>
                    <h3 class="mt-4.5 font-sans text-lg font-bold">{{ $l['judul'] }}</h3>
                    <p class="mt-1.5 text-base text-abu">{{ $l['isi'] }}</p>
                    <span class="mt-3 inline-block text-[13px] font-semibold text-teal">{{ $l['siapa'] }}</span>
                </li>
            @endforeach
        </ol>
    </div>
</section>
