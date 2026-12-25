<?php

namespace App\Console\Commands;

use App\Support\Audit;
use App\Support\BackupManager;
use Illuminate\Console\Command;

class BackupRun extends Command
{
    protected $signature = 'backup:run {--label=scheduled : Label nama file} {--keep= : Jumlah backup yang disimpan (default dari BACKUP_KEEP)}';

    protected $description = 'Buat backup database + foto upload ke storage/app/backups';

    public function handle(BackupManager $backups): int
    {
        $name = $backups->create($this->option('label'));
        $keep = (int) ($this->option('keep') ?: config('app.backup_keep', 7));
        $pruned = $backups->prune(max($keep, 1));

        Audit::log('backup_created', 'backup', "Backup dibuat ({$name}) via command");

        $this->info("Backup dibuat: {$name}");
        if ($pruned) {
            $this->line("{$pruned} backup lama dihapus (menyimpan {$keep} terbaru).");
        }

        return self::SUCCESS;
    }
}
