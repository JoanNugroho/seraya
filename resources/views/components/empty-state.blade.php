{{-- Keadaan kosong: satu kalimat penjelas + satu aksi (opsional). Tanpa ilustrasi besar. --}}
@props(['aksiHref' => null, 'aksiLabel' => null, 'kain' => false])

<div {{ $attributes->class(['rounded-3xl border border-dashed border-teal-logo bg-white/60 px-6 py-10 text-center']) }}>
    <p class="mx-auto max-w-[46ch] text-tinta">{{ $slot }}</p>
    @if ($aksiHref && $aksiLabel)
        @if ($kain)
            <x-aksi-kain :href="$aksiHref" class="mt-5">{{ $aksiLabel }}</x-aksi-kain>
        @else
            <x-button :href="$aksiHref" class="mt-5">{{ $aksiLabel }}</x-button>
        @endif
    @endif
</div>
