<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

/**
 * Membuat akun administrator. Admin sengaja tidak bisa dibuat lewat halaman registrasi.
 * Password diketik sendiri (tersembunyi) dan tidak pernah disimpan di repository.
 */
class MakeAdminCommand extends Command
{
    protected $signature = 'seraya:admin {email : Email akun admin} {--name=Administrator : Nama tampilan}';

    protected $description = 'Buat akun administrator SERAYA, atau jadikan akun yang ada sebagai administrator';

    public function handle(): int
    {
        $email = mb_strtolower(trim($this->argument('email')));

        if (Validator::make(['email' => $email], ['email' => ['required', 'email']])->fails()) {
            $this->error('Format email belum benar.');

            return self::FAILURE;
        }

        $existing = User::firstWhere('email', $email);
        if ($existing) {
            if (! $this->confirm("Akun {$email} sudah ada sebagai {$existing->role->label()}. Jadikan administrator?")) {
                return self::FAILURE;
            }
            $existing->role = UserRole::Admin;
            $existing->status = UserStatus::Active;
            $existing->save();
            $this->info("{$email} sekarang administrator.");

            return self::SUCCESS;
        }

        $password = (string) $this->secret('Password (minimal 8 karakter)');
        $confirmation = (string) $this->secret('Ulangi password');

        $validator = Validator::make(
            ['password' => $password, 'password_confirmation' => $confirmation],
            ['password' => ['required', 'confirmed', Password::defaults()]],
        );
        if ($validator->fails()) {
            $this->error('Password tidak valid atau tidak sama. Tidak ada akun yang dibuat.');

            return self::FAILURE;
        }

        $user = new User(['name' => $this->option('name'), 'email' => $email, 'password' => $password]);
        $user->role = UserRole::Admin;
        $user->status = UserStatus::Active;
        $user->email_verified_at = now();
        $user->save();

        $this->info("Administrator {$email} dibuat.");

        return self::SUCCESS;
    }
}
