{{--
    Satu bagian form panjang (fieldset + legend), untuk form yang "dibuat bertahap".
    <x-form.bagian nomor="1" judul="Jenis material" deskripsi="...">field...</x-form.bagian>
--}}
@props(['judul', 'nomor' => null, 'deskripsi' => null])

<fieldset {{ $attributes->class(['border-t border-garis pt-7 pb-2 first-of-type:border-t-0 first-of-type:pt-0']) }}>
    <legend class="float-left mb-1 w-full font-serif text-2xl text-teal">
        @if ($nomor)<span class="mr-2 font-sans font-bold text-abu">{{ $nomor }}.</span>@endif{{ $judul }}
    </legend>
    @if ($deskripsi)
        <p class="clear-left mb-5 text-base text-abu">{{ $deskripsi }}</p>
    @else
        <div class="clear-left mb-4"></div>
    @endif
    {{ $slot }}
</fieldset>
