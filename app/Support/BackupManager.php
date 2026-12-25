<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use RuntimeException;
use ZipArchive;

/**
 * Backup & restore tanpa mysqldump, jadi tetap jalan di shared hosting (cPanel).
 *
 * Isi file backup (.zip):
 *   manifest.json   → info backup + checksum database.json
 *   database.json   → isi semua tabel aplikasi
 *   files/...       → foto yang di-upload admin (public/uploads, storage/app/public)
 *
 * File disimpan di storage/app/backups (di luar folder public, tidak bisa diakses dari web).
 */
class BackupManager
{
    public const FORMAT_VERSION = 1;

    /** Tabel sementara / milik framework yang tidak perlu di-backup. */
    private const SKIP_TABLES = [
        'migrations', 'sessions', 'cache', 'cache_locks',
        'jobs', 'job_batches', 'failed_jobs', 'password_reset_tokens',
    ];

    public function directory(): string
    {
        $dir = storage_path('app/backups');
        File::ensureDirectoryExists($dir, 0750);

        // Lapisan tambahan kalau suatu saat folder storage ter-expose oleh web server
        if (! File::exists($dir . '/.htaccess')) {
            File::put($dir . '/.htaccess', "Require all denied\n");
        }

        return $dir;
    }

    /**
     * Folder yang ikut di-backup. Key = nama di dalam zip, value = path asli.
     */
    public function fileRoots(): array
    {
        return [
            'public_uploads' => public_path('uploads'),
            'storage_public' => storage_path('app/public'),
        ];
    }

    /** @return array<int, array{name: string, size: int, created_at: int}> */
    public function list(): array
    {
        return collect(File::files($this->directory()))
            ->filter(fn ($f) => $f->getExtension() === 'zip')
            ->map(fn ($f) => [
                'name'       => $f->getFilename(),
                'size'       => $f->getSize(),
                'created_at' => $f->getMTime(),
            ])
            ->sortByDesc('created_at')
            ->values()
            ->all();
    }

    /** Ambil path backup dengan aman dari nama file (cegah path traversal). */
    public function path(string $name): string
    {
        if (! preg_match('/^backup-[0-9]{8}-[0-9]{6}(-[a-z0-9]+)?\.zip$/', $name)) {
            throw new RuntimeException('Nama file backup tidak valid.');
        }

        $path = $this->directory() . DIRECTORY_SEPARATOR . $name;

        if (! File::exists($path)) {
            throw new RuntimeException('File backup tidak ditemukan.');
        }

        return $path;
    }

    public function create(string $label = 'manual'): string
    {
        $this->ensureZip();

        $name = 'backup-' . now()->format('Ymd-His') . '-' . Str::slug($label) . '.zip';
        $path = $this->directory() . DIRECTORY_SEPARATOR . $name;

        // 1. Database
        $tables = [];
        foreach ($this->tables() as $table) {
            $tables[$table] = DB::table($table)->get()->map(fn ($row) => (array) $row)->all();
        }
        $databaseJson = json_encode($tables, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $zip = new ZipArchive();
        if ($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Gagal membuat file backup.');
        }

        $zip->addFromString('database.json', $databaseJson);

        // 2. File upload
        $fileCount = 0;
        foreach ($this->fileRoots() as $key => $root) {
            if (! File::isDirectory($root)) {
                continue;
            }
            foreach (File::allFiles($root) as $file) {
                if ($file->getFilename() === '.gitignore') {
                    continue;
                }
                $relative = str_replace('\\', '/', $file->getRelativePathname());
                $zip->addFile($file->getRealPath(), "files/{$key}/{$relative}");
                $fileCount++;
            }
        }

        // 3. Manifest
        $zip->addFromString('manifest.json', json_encode([
            'format_version'  => self::FORMAT_VERSION,
            'app'             => config('app.name'),
            'created_at'      => now()->toIso8601String(),
            'label'           => $label,
            'tables'          => array_map('count', $tables),
            'file_count'      => $fileCount,
            'database_sha256' => hash('sha256', $databaseJson),
        ], JSON_PRETTY_PRINT));

        $zip->close();
        @chmod($path, 0640);

        return $name;
    }

    /**
     * Pulihkan database + file dari backup.
     * Sebelum restore, otomatis dibuat backup "pre-restore" supaya bisa dibatalkan.
     */
    public function restore(string $name, bool $withSafetyBackup = true): array
    {
        $this->ensureZip();
        $path = $this->path($name);

        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw new RuntimeException('File backup rusak atau bukan zip.');
        }

        $manifest = json_decode((string) $zip->getFromName('manifest.json'), true);
        $databaseJson = $zip->getFromName('database.json');

        if (! is_array($manifest) || $databaseJson === false) {
            $zip->close();
            throw new RuntimeException('Backup tidak lengkap (manifest/database hilang).');
        }
        if (($manifest['format_version'] ?? null) !== self::FORMAT_VERSION) {
            $zip->close();
            throw new RuntimeException('Versi format backup tidak didukung.');
        }
        if (! hash_equals((string) ($manifest['database_sha256'] ?? ''), hash('sha256', $databaseJson))) {
            $zip->close();
            throw new RuntimeException('Checksum database tidak cocok. Backup mungkin rusak atau sudah diubah.');
        }

        $tables = json_decode($databaseJson, true);
        $existing = $this->tables();

        $safetyBackup = $withSafetyBackup ? $this->create('pre-restore') : null;

        // 1. Database (dalam transaksi: kalau gagal, data lama tidak hilang)
        Schema::disableForeignKeyConstraints();
        try {
            DB::transaction(function () use ($tables, $existing) {
                foreach ($tables as $table => $rows) {
                    if (! in_array($table, $existing, true)) {
                        continue; // tabel yang sudah tidak ada di skema dilewati
                    }
                    DB::table($table)->delete();
                    foreach (array_chunk($rows, 200) as $chunk) {
                        DB::table($table)->insert($chunk);
                    }
                }
            });
        } finally {
            Schema::enableForeignKeyConstraints();
        }

        // 2. File, hanya ke folder yang diizinkan (cegah "zip slip")
        $roots = $this->fileRoots();
        $restoredFiles = 0;
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entry = $zip->getNameIndex($i);
            if (! preg_match('#^files/([a-z_]+)/(.+)$#', $entry, $m) || ! isset($roots[$m[1]])) {
                continue;
            }
            $relative = $m[2];
            if (str_contains($relative, '..') || str_starts_with($relative, '/') || str_contains($relative, "\0")) {
                continue;
            }

            $target = $roots[$m[1]] . DIRECTORY_SEPARATOR . $relative;
            File::ensureDirectoryExists(dirname($target));
            File::put($target, $zip->getFromIndex($i));
            $restoredFiles++;
        }

        $zip->close();

        return [
            'tables'        => array_map('count', $tables),
            'files'         => $restoredFiles,
            'safety_backup' => $safetyBackup,
        ];
    }

    public function delete(string $name): void
    {
        File::delete($this->path($name));
    }

    /** Hapus backup lama, sisakan $keep terbaru. */
    public function prune(int $keep): int
    {
        $old = array_slice($this->list(), $keep);
        foreach ($old as $backup) {
            File::delete($this->directory() . DIRECTORY_SEPARATOR . $backup['name']);
        }

        return count($old);
    }

    private function tables(): array
    {
        return collect(Schema::getTableListing(schemaQualified: false))
            ->reject(fn ($t) => in_array($t, self::SKIP_TABLES, true) || str_starts_with($t, 'sqlite_'))
            ->values()
            ->all();
    }

    private function ensureZip(): void
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('Ekstensi PHP zip belum aktif. Aktifkan di cPanel → Select PHP Version → Extensions.');
        }
    }
}
