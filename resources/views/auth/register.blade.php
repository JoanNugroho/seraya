<x-auth.kerangka halaman="Daftar" judul="Buat akun" class="kartu-daftar">
    <form method="POST" action="{{ route('register') }}" novalidate>
        @csrf
        <fieldset class="mb-3" @error('role') aria-describedby="role-error" @enderror>
            <legend class="sr-only">Pilih peran</legend>
            <div class="grid grid-cols-2 gap-2">
                @foreach ($roles as $role)
                    <label @class([
                        'flex min-h-12 cursor-pointer items-center justify-center gap-2 rounded-xl border px-1 transition-colors hover:border-teal-logo',
                        'has-checked:border-teal has-checked:bg-biru-tipis has-focus-visible:outline-3 has-focus-visible:outline-offset-3 has-focus-visible:outline-merah',
                        'border-merah-tombol' => $errors->has('role'),
                        'border-garis' => ! $errors->has('role'),
                    ])>
                        <input type="radio" name="role" value="{{ $role->value }}"{!! old('role', $selectedRole ?? null) === $role->value ? ' checked' : '' !!} required
                               class="size-4 shrink-0 accent-teal focus-visible:outline-none">
                        <span>
                            <span class="block font-bold text-teal">{{ $role->label() }}</span>
                            <span class="sr-only">{{ $role->value === 'provider' ? 'Saya punya sisa kain atau stok material' : 'Saya butuh bahan untuk produksi' }}</span>
                        </span>
                    </label>
                @endforeach
            </div>
            @error('role')
                <p id="role-error" role="alert" class="mt-2 font-medium text-merah-tombol">{{ $message }}</p>
            @enderror
        </fieldset>

        <div class="isian-daftar grid gap-x-4 sm:grid-cols-2">
            <x-form.field name="name" label="Nama" required autocomplete="name" />
            <x-form.field name="email" label="Email" type="email" required autocomplete="email" />
            <x-form.field name="location" label="Kota/kecamatan" required autocomplete="address-level2" />
            <x-form.field name="phone" label="Telepon (opsional)" type="tel" autocomplete="tel" inputmode="tel"
                hint="Dibagikan setelah permintaan diterima." />
            <x-form.password name="password" label="Password" required autocomplete="new-password" placeholder="Minimal 8 karakter" />
            <x-form.password name="password_confirmation" label="Ulangi password" required autocomplete="new-password" />
        </div>
        <x-button type="submit" class="w-full">Daftar <x-ikon nama="panah" ukuran="size-4" /></x-button>
    </form>

    <x-slot:bawah>
        Sudah punya akun? <a href="{{ route('login') }}" class="inline-flex min-h-12 items-center">Masuk</a>
    </x-slot:bawah>
</x-auth.kerangka>
