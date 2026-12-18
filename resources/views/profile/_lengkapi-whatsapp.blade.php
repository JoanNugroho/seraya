@php($penyedia = auth()->user()->isRole(\App\Enums\UserRole::Provider))
<link rel="stylesheet" href="{{ asset('css/lengkapi-wa-v76.css') }}">
<dialog id="wa76" aria-labelledby="judul-wa76" aria-describedby="pesan-wa76">
    <button type="button" id="close76" aria-label="Tutup" data-tutup-wa>×</button>
    <div class="banner">
 <svg class="thread" viewBox="0 0 450 116" fill="none" aria-hidden="true"><path d="M-10 90C75 100 107 12 135 49S79 84 97 50C119 13 158 93 226 67S315 16 344 43C371 68 305 92 324 55S413 99 466 55" stroke="#b44433" stroke-width="2" stroke-dasharray="5 5"/><path fill="#d08a27" d="M161 25q1 11 11 11-10 1-11 12-1-11-11-12 10 0 11-11M290 69q1 12 12 12-11 1-12 13-1-12-12-13 11 0 12-12"/></svg>
 <div class="badge"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"><path d="M3.6 17.3A10 10 0 1 1 7 20.6L2 22Z"/><path transform="translate(5.5 5.5) scale(.55)" fill="currentColor" d="M5 3h3l2 5-2 2q2 4 6 6l2-2 5 2v3q0 2-3 2Q5 19 3 6q0-3 2-3Z"/></svg></div></div>

    <div class="inside">
        <h2 id="judul-wa76" tabindex="-1" autofocus>Lengkapi profil dulu, ya</h2>
        <div data-pesan-wa>
            <p id="pesan-wa76">Tambahkan <strong>nomor WhatsApp aktif</strong> di profil sebelum {{ $penyedia ? 'menerima' : 'mengajukan' }} permintaan ini.</p>
            <div class="safe">
                <svg viewBox="0 0 24 24"><rect x="5" y="10" width="14" height="11" rx="3"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"/></svg>
                {{ $penyedia ? 'Nomormu hanya dibagikan kepada pengrajin setelah kamu menerima permintaannya.' : 'Nomormu hanya dibagikan kepada penyedia yang menerima permintaanmu.' }}
            </div>
            <button type="button" data-lengkapi class="primary">Lengkapi profil <svg viewBox="0 0 24 24"><path d="M3 12h17m-7-7 7 7-7 7"/></svg></button>
            <button type="button" data-tutup-wa>Nanti saja</button>
        </div>
        <form method="POST" action="{{ route('profile.whatsapp') }}" hidden>
            @csrf
            @method('PATCH')
            <p>{{ auth()->user()->name }}</p>
            <label for="nomor-wa76">Nomor WhatsApp (wajib)</label>
            <div class="input"><b id="kode-wa76">+62</b>
                <input id="nomor-wa76" type="tel" name="phone" required autocomplete="tel-national"
                       placeholder="812 3456 7890" aria-describedby="kode-wa76 error-wa76">
            </div>
            <div id="error-wa76" role="alert"></div>
            <button type="submit" class="primary">Simpan dan kembali</button>
            <small>Setelah menyimpan nomor, tekan lagi tombol permintaan untuk melanjutkan.</small>
        </form>
    </div>
</dialog>
<script defer src="{{ asset('js/lengkapi-wa-v76.js') }}"></script>
