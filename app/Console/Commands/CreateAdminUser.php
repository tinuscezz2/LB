<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

/**
 * Buat / reset akun admin dari terminal (SSH), tanpa password tertulis di kode.
 */
class CreateAdminUser extends Command
{
    protected $signature = 'admin:create {email} {--name=Admin} {--role=admin}';

    protected $description = 'Buat akun admin baru atau reset password akun yang sudah ada';

    public function handle(): int
    {
        $email = Str::lower($this->argument('email'));
        $role = $this->option('role');

        if (! array_key_exists($role, User::ROLES)) {
            $this->error('Role harus salah satu dari: ' . implode(', ', array_keys(User::ROLES)));

            return self::FAILURE;
        }

        $password = $this->secret('Password baru (min. 10 karakter, huruf besar, kecil, dan angka)');
        $confirm = $this->secret('Ulangi password');

        $validator = Validator::make(
            ['email' => $email, 'password' => $password, 'password_confirmation' => $confirm],
            ['email' => 'required|email', 'password' => ['required', 'confirmed', Password::defaults()]]
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = User::firstOrNew(['email' => $email]);
        $user->fill(['name' => $user->exists ? $user->name : $this->option('name'), 'password' => $password]);
        $user->forceFill([
            'role'                 => $role,
            'is_active'            => true,
            'must_change_password' => false,
            'password_changed_at'  => now(),
        ])->save();

        $this->info(($user->wasRecentlyCreated ? 'Akun dibuat: ' : 'Password direset: ') . $email . " ({$role})");

        return self::SUCCESS;
    }
}
