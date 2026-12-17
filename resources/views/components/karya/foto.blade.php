@props(['need'])
<img src="{{ \App\Support\TampilanPengrajin::foto($need) }}" alt="Ilustrasi {{ $need->category?->name ?? 'kain' }}">
<button type="button" class="zoom" aria-label="Perbesar foto kain" data-zoom-kain hidden><x-karya.ikon nama="zoom" /></button>
