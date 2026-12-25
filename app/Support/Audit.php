<?php

namespace App\Support;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Throwable;

/**
 * Pencatat audit trail. Dipanggil dari trait Auditable, listener event login,
 * dan controller untuk aksi yang bukan perubahan model (mis. backup).
 */
class Audit
{
    /** Field yang tidak boleh ikut tersimpan di log (rahasia atau tidak berguna). */
    private const HIDDEN_FIELDS = ['password', 'remember_token', 'updated_at', 'created_at'];

    public static function log(
        string $event,
        string $category,
        string $description,
        ?Model $subject = null,
        ?array $changes = null,
        ?string $userEmail = null,
    ): void {
        try {
            $request = request();
            $user = Auth::user();

            AuditLog::create([
                'user_id'      => $user?->getKey(),
                'user_email'   => $userEmail ?? $user?->email,
                'event'        => $event,
                'category'     => $category,
                'subject_type' => $subject ? class_basename($subject) : null,
                'subject_id'   => $subject?->getKey(),
                'description'  => Str::limit($description, 250),
                'changes'      => $changes ? self::clean($changes) : null,
                'ip_address'   => $request?->ip(),
                'user_agent'   => Str::limit((string) $request?->userAgent(), 250, ''),
            ]);
        } catch (Throwable $e) {
            // Audit tidak boleh membuat aplikasi utama gagal (mis. saat tabel belum dimigrasi)
            report($e);
        }
    }

    private static function clean(array $changes): array
    {
        foreach (self::HIDDEN_FIELDS as $field) {
            unset($changes[$field]);
        }

        // Potong nilai teks panjang supaya tabel log tidak membengkak
        array_walk_recursive($changes, function (&$value) {
            if (is_string($value)) {
                $value = Str::limit($value, 300);
            }
        });

        return $changes;
    }
}
