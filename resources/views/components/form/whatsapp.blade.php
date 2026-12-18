@props(['value' => null])
@php
    $nomor = \App\Support\NomorWhatsApp::normalisasi(old('phone', $value));
    $isian = is_string($nomor) ? preg_replace('/^\+62(?=8)/', '', $nomor) : '';
@endphp
<div class="mb-5">
    <label for="phone" class="mb-1.5 block font-semibold text-tinta">
        <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#11754f" stroke-width="1.8" stroke-linejoin="round" style="display:inline;vertical-align:-3px">
            <path d="M3.6 17.3A10 10 0 1 1 7 20.6L2 22Z"/>
            <path transform="translate(5.5 5.5) scale(.55)" fill="#11754f" d="M5 3h3l2 5-2 2q2 4 6 6l2-2 5 2v3q0 2-3 2Q5 19 3 6q0-3 2-3Z"/>
        </svg>
        Nomor WhatsApp (wajib)
    </label>
    <div class="relative">
        <span id="kode-negara" class="pointer-events-none absolute inset-y-0 left-4 flex items-center font-semibold text-teal">+62</span>
        <input id="phone" name="phone" type="tel" required autocomplete="tel-national" inputmode="tel"
               placeholder="812 3456 7890" value="{{ $isian }}" style="padding-left:3.6rem"
               aria-describedby="kode-negara phone-hint phone-error" @error('phone') aria-invalid="true" @enderror
               class="block min-h-12 w-full rounded-xl border border-garis bg-white px-4 text-tinta placeholder:text-abu/70 focus:border-teal">
    </div>
    <p id="phone-hint" class="mt-1.5 text-base text-abu">Gunakan nomor WhatsApp aktif. Kontak dibagikan setelah permintaan diterima.</p>
    <p id="phone-error" role="alert" class="mt-1.5 text-base font-medium text-merah-tombol"
       @unless ($errors->has('phone')) hidden @endunless>{{ $errors->first('phone') }}</p>
</div>
<script>
(() => {
    const field = document.getElementById('phone');
    const error = document.getElementById('phone-error');
    function validate() {
        const raw = field.value.trim();
        const match = raw.replace(/[ ()-]/g, '').match(/^(?:0|\+?62)?(8[1-9][0-9]{7,10})$/);
        if (match) field.value = match[1];
        error.hidden = !!match;
        error.textContent = match ? '' : raw ? 'Format nomor WhatsApp belum sesuai. Contoh 0812 3456 7890.' : 'Nomor WhatsApp wajib diisi.';
        field.setAttribute('aria-invalid', String(!match));
        return !!match;
    }
    field.addEventListener('input', () => {
        error.hidden = true;
        field.removeAttribute('aria-invalid');
    });
    field.addEventListener('blur', validate);
    field.form.addEventListener('submit', event => {
        if (!validate()) {
            event.preventDefault();
            field.focus();
        }
    });
})();
</script>
