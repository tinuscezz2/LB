<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // RBAC: admin = pemilik (akses penuh), staff = hanya kelola konten & kamar
            $table->string('role', 20)->default('staff')->after('password');
            $table->boolean('is_active')->default(true)->after('role');

            // Login hardening
            $table->boolean('must_change_password')->default(false)->after('is_active');
            $table->timestamp('password_changed_at')->nullable()->after('must_change_password');
            $table->timestamp('last_login_at')->nullable()->after('password_changed_at');
            $table->string('last_login_ip', 45)->nullable()->after('last_login_at');
        });

        // Akun yang sudah ada sebelum fitur ini (admin@lounusa.com) dijadikan admin,
        // dan wajib ganti password karena sebelumnya memakai password bawaan seeder.
        DB::table('users')->update([
            'role'                 => 'admin',
            'must_change_password' => true,
        ]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role', 'is_active', 'must_change_password',
                'password_changed_at', 'last_login_at', 'last_login_ip',
            ]);
        });
    }
};
