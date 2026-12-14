{{--
    Kerangka halaman masuk/daftar: form di kiri, panel penjelas biru di kanan (desktop).
    Panel sengaja tanpa angka statistik atau testimoni.
    <x-auth.kerangka judul="Masuk" deskripsi="...">form... <x-slot:bawah>tautan silang</x-slot:bawah></x-auth.kerangka>
--}}
@props(['judul', 'deskripsi' => null])

<div class="grid items-start gap-8 lg:grid-cols-[minmax(0,1fr)_minmax(0,420px)] lg:gap-12">
    <div class="mx-auto w-full max-w-[560px] lg:mx-0">
        <h1 class="text-[clamp(32px,4.4vw,46px)]">{{ $judul }}</h1>
        @if ($deskripsi)
            <p class="mt-2 text-abu">{{ $deskripsi }}</p>
        @endif

        <div class="mt-7 rounded-3xl border border-garis bg-white p-5 sm:p-8">
            {{ $slot }}
        </div>

        @isset($bawah)
            <p class="mt-6 text-center lg:text-left">{{ $bawah }}</p>
        @endisset
    </div>

    <aside aria-label="Tentang SERAYA" class="hidden overflow-hidden rounded-3xl bg-biru p-8 lg:sticky lg:top-28 lg:block">
        <p class="font-serif text-[28px] leading-tight text-teal">Satu kebutuhan, dipenuhi bersama.</p>
        <p class="mt-3 text-tinta">SERAYA mempertemukan penyedia sisa kain dengan pengrajin dan UMKM. Kalau satu penyedia tidak punya cukup stok, beberapa penyedia digabung jadi satu paket pasokan.</p>

        {{-- Ilustrasi: tiga potongan kain bertumpuk menjadi satu paket --}}
        <div aria-hidden="true" class="relative mt-10 h-44">
            <div class="kain-kanvas absolute inset-x-6 top-0 h-16 -rotate-3 rounded-xl shadow-[0_10px_20px_-12px_rgb(34_49_47/.5)]"></div>
            <div class="kain-lurik absolute inset-x-2 top-12 h-16 rotate-2 rounded-xl shadow-[0_10px_20px_-12px_rgb(34_49_47/.5)]"></div>
            <div class="kain-denim absolute inset-x-8 top-24 h-16 -rotate-1 rounded-xl shadow-[0_10px_20px_-12px_rgb(34_49_47/.5)]"></div>
        </div>
        <p class="mt-4 text-base text-teal">Pencocokan memakai aturan yang jelas, dan alasannya selalu ditampilkan.</p>
    </aside>
</div>
