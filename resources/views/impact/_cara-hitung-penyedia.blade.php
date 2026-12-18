{{-- Dialog "Cara hitung" halaman dampak penyedia. Perlu $dialogId; $rumus (string|null) contoh perhitungan. --}}
<dialog class="impact-info" id="{{ $dialogId }}" aria-labelledby="{{ $dialogId }}-title">
    <h2 id="{{ $dialogId }}-title">Cara hitung</h2>
    <p>Persentase dihitung dari jumlah yang dipakai kembali dibagi jumlah yang diterima pengrajin.</p>
    @if ($rumus)
        <b>{{ $rumus }}</b>
    @endif
    <p>Data hanya berasal dari konfirmasi pengrajin. Setiap satuan dihitung terpisah, tanpa konversi ke CO₂ atau rupiah.</p>
    <form method="dialog"><button type="submit">Tutup</button></form>
</dialog>
