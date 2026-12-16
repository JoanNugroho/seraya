{{--
    Kepala halaman: tautan kembali (opsional), judul h1, deskripsi singkat, dan slot aksi di kanan.
    <x-page-header judul="Penawaran saya" deskripsi="..." :kembali="route(...)" kembali-label="Kembali ke ...">
        <x-slot:aksi><x-button :href="...">Tambah material</x-button></x-slot:aksi>
    </x-page-header>
--}}
@props(['judul', 'nomor' => null, 'deskripsi' => null, 'kembali' => null, 'kembaliLabel' => 'Kembali'])

<div {{ $attributes->class(['mb-8']) }}>
    @if ($kembali)
        <a href="{{ $kembali }}" class="-ml-2 mb-3 inline-flex min-h-12 items-center gap-2 rounded-full px-2 font-semibold text-teal no-underline hover:underline">
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4 6 9l5 5"/></svg>
            {{ $kembaliLabel }}
        </a>
    @endif
    <div class="flex flex-wrap items-end justify-between gap-x-6 gap-y-4">
        <div class="min-w-0 max-w-3xl">
            @include('dashboard.judul', [
                'judul' => $judul,
                'nomor' => $nomor,
                'denganBenang' => request()->routeIs('admin.*.index', 'buyer.*.index', 'provider.*.index'),
            ])
            @if ($deskripsi)
                <p class="mt-2 text-abu">{{ $deskripsi }}</p>
            @endif
        </div>
        @isset($aksi)
            <div class="flex flex-wrap items-center gap-3">{{ $aksi }}</div>
        @endisset
    </div>
</div>
