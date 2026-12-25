<?php

use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Jadwal Otomatis
|--------------------------------------------------------------------------
| Aktifkan dengan 1 cron job di cPanel (Cron Jobs → setiap menit):
|   * * * * * cd /home/USER/lbresort && php artisan schedule:run >> /dev/null 2>&1
*/

// Backup harian jam 02:00 WIB, simpan BACKUP_KEEP file terbaru
Schedule::command('backup:run --label=daily')
    ->dailyAt('02:00')
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping();

// Hapus audit log yang lebih tua dari AUDIT_RETENTION_DAYS hari
Schedule::call(function () {
    \App\Models\AuditLog::where('created_at', '<', now()->subDays((int) config('app.audit_retention_days', 365)))->delete();
})->weekly()->name('prune-audit-logs');
