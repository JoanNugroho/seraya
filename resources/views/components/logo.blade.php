{{-- Logo SERAYA dipotong dari file logo (docs/assets/seraya-logo.webp) agar hanya wordmark yang tampil. --}}
<span {{ $attributes->merge(['class' => 'relative block h-[41px] w-[132px] flex-none overflow-hidden']) }}>
    <img src="{{ asset('images/seraya-logo.webp') }}" alt="SERAYA" class="absolute top-[-29px] left-[-30px] w-[185px] max-w-none">
</span>
