<?php

namespace App\Console\Commands;

use App\Support\Audit;
use App\Support\BackupManager;
use Illuminate\Console\Command;
use Throwable;

class BackupRestore extends Command
{
    protected $signature = 'backup:restore {file? : Nama file backup (kosongkan untuk memilih)} {--force : Lewati konfirmasi}';

    protected $description = 'Pulihkan database + foto upload dari file backup';

    public function handle(BackupManager $backups): int
    {
        $list = $backups->list();
        if (! $list) {
            $this->error('Belum ada file backup di storage/app/backups.');

            return self::FAILURE;
        }

        $name = $this->argument('file')
            ?? $this->choice('Pilih backup yang akan dipulihkan', array_column($list, 'name'), 0);

        if (! $this->option('force')
            && ! $this->confirm("Data saat ini akan DIGANTI dengan isi {$name}. Lanjutkan?")) {
            $this->line('Dibatalkan.');

            return self::SUCCESS;
        }

        try {
            $result = $backups->restore($name);
        } catch (Throwable $e) {
            $this->error('Restore gagal: ' . $e->getMessage());

            return self::FAILURE;
        }

        Audit::log('backup_restored', 'backup', "Restore dari {$name} via command (backup pengaman: {$result['safety_backup']})");

        $this->info("Restore selesai dari {$name}.");
        $this->table(['Tabel', 'Jumlah baris'], collect($result['tables'])->map(fn ($c, $t) => [$t, $c])->values());
        $this->line("File dipulihkan: {$result['files']}");
        $this->line("Backup pengaman sebelum restore: {$result['safety_backup']}");

        return self::SUCCESS;
    }
}
