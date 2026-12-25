<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use Auditable, HasFactory, Notifiable;

    protected string $auditCategory = 'user';

    /** Login rutin tidak perlu dicatat sebagai "perubahan user" (sudah dicatat sebagai event login). */
    protected array $auditExclude = ['last_login_at', 'last_login_ip', 'remember_token'];

    public const ROLE_ADMIN = 'admin';
    public const ROLE_STAFF = 'staff';

    public const ROLES = [
        self::ROLE_ADMIN => 'Admin (Pemilik)',
        self::ROLE_STAFF => 'Staff (Kelola Konten)',
    ];

    /**
     * Kolom role, is_active, dan kolom keamanan lain sengaja TIDAK dimasukkan ke fillable
     * supaya tidak bisa diubah lewat mass-assignment dari request.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at'    => 'datetime',
            'password'             => 'hashed',
            'is_active'            => 'boolean',
            'must_change_password' => 'boolean',
            'password_changed_at'  => 'datetime',
            'last_login_at'        => 'datetime',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function roleLabel(): string
    {
        return self::ROLES[$this->role] ?? ucfirst((string) $this->role);
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }

    public function auditLabel(): string
    {
        return 'user ' . $this->email;
    }
}
