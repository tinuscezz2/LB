<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Membuat akun admin pertama TANPA password tertulis di kode.
     *
     * - Kalau ADMIN_PASSWORD diisi di .env → dipakai.
     * - Kalau tidak → dibuat password acak dan ditampilkan sekali di terminal.
     * Akun wajib ganti password saat login pertama.
     */
    public function run(): void
    {
        $email = Str::lower(env('ADMIN_EMAIL', 'admin@lounusa.com'));

        if (User::where('email', $email)->exists()) {
            $this->command?->info("Admin {$email} sudah ada, dilewati.");

            return;
        }

        $password = env('ADMIN_PASSWORD') ?: Str::password(16);

        $user = new User([
            'name'     => env('ADMIN_NAME', 'Admin'),
            'email'    => $email,
            'password' => $password,
        ]);
        $user->forceFill([
            'role'                 => User::ROLE_ADMIN,
            'is_active'            => true,
            'must_change_password' => true,
        ])->save();

        $this->command?->warn("Akun admin dibuat: {$email}");
        if (! env('ADMIN_PASSWORD')) {
            $this->command?->warn("Password sementara: {$password}  (wajib diganti saat login pertama)");
        }
    }
}
