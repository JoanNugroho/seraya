{{--
    Satu angka penting sebagai tautan ke halaman terkait (bukan kartu dekoratif).
    <x-stat label="Permintaan menunggu jawaban" :nilai="$permintaanMenunggu" :href="route('provider.requests.index')" />
--}}
@props(['label', 'nilai', 'href' => null])

@php($tag = $href ? 'a' : 'div')

<{{ $tag }} @if ($href) href="{{ $href }}" @endif
    {{ $attributes->class([
        'group flex min-h-12 items-baseline gap-3 rounded-2xl border border-garis bg-white px-5 py-4 no-underline',
        'hover:border-teal-logo' => $href,
    ]) }}>
    <span class="font-sans text-[34px] leading-none font-bold tabular-nums text-teal">{{ $nilai }}</span>
    <span class="text-tinta group-hover:underline">{{ $label }}</span>
</{{ $tag }}>
