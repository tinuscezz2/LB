<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    public const UPDATED_AT = null; // log hanya ditulis sekali, tidak pernah diubah

    protected $fillable = [
        'user_id', 'user_email', 'event', 'category', 'subject_type', 'subject_id',
        'description', 'changes', 'ip_address', 'user_agent',
    ];

    protected $casts = [
        'changes'    => 'array',
        'created_at' => 'datetime',
    ];

    public const CATEGORIES = [
        'auth'    => 'Login / Logout',
        'content' => 'Konten Website',
        'room'    => 'Kamar',
        'contact' => 'Contact Info',
        'user'    => 'Manajemen User',
        'backup'  => 'Backup & Restore',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
