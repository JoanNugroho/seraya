<x-auth.kerangka halaman="Daftar" judul="Buat akun SERAYA" class="kartu-daftar">
    <form method="POST" action="{{ route('register') }}" novalidate>
        @csrf
        <fieldset class="mb-5" @error('role') aria-describedby="role-error" @enderror>
            <legend class="mb-2 font-semibold">Saya mendaftar sebagai</legend>
            <div class="grid gap-3 min-[420px]:grid-cols-2">
                @foreach ($roles as $role)
                    <label @class([
                        'flex cursor-pointer gap-2.5 rounded-2xl border p-3 transition-colors hover:border-teal-logo',
                        'has-checked:border-teal has-checked:bg-biru-tipis has-focus-visible:outline-3 has-focus-visible:outline-offset-3 has-focus-visible:outline-merah',
                        'border-merah-tombol' => $errors->has('role'),
                        'border-garis' => ! $errors->has('role'),
                    ])>
                        <input type="radio" name="role" value="{{ $role->value }}"{!! old('role', $selectedRole ?? null) === $role->value ? ' checked' : '' !!} required
                               class="mt-0.5 size-5 shrink-0 accent-teal focus-visible:outline-none">
                        <span>
                            <span class="block font-bold text-teal">{{ $role->label() }}</span>
                            <span class="mt-1 block text-[15px] leading-snug">{{ $role->value === 'provider' ? 'Saya punya sisa kain atau stok material' : 'Saya butuh bahan untuk produksi' }}</span>
                        </span>
                    </label>
                @endforeach
            </div>
            @error('role')
                <p id="role-error" role="alert" class="mt-2 font-medium text-merah-tombol">{{ $message }}</p>
            @enderror
        </fieldset>

        <div class="grid gap-x-4 sm:grid-cols-2">
            <x-form.field name="name" label="Nama" required autocomplete="name" placeholder="Nama atau usaha" />
            <x-form.field name="email" label="Email" type="email" required autocomplete="email" placeholder="nama@email.com" />
            <x-form.field name="location" label="Kota atau kecamatan" required autocomplete="address-level2" placeholder="Contoh: Laweyan" />
            <x-form.field name="phone" label="Telepon (opsional)" type="tel" autocomplete="tel" inputmode="tel" placeholder="08xxxxxxxxxx"
                hint="Nomor dibagikan ke mitra setelah permintaan diterima." />
            <x-form.password name="password" label="Password" required autocomplete="new-password" placeholder="Minimal 8 karakter" />
            <x-form.password name="password_confirmation" label="Konfirmasi password" required autocomplete="new-password" placeholder="Ketik ulang" />
        </div>
        <x-button type="submit" class="w-full">Daftar <x-ikon nama="panah" ukuran="size-4" /></x-button>
    </form>

    <x-slot:bawah>
        Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
    </x-slot:bawah>
</x-auth.kerangka>
