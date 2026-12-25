<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Audit;
use App\Support\BackupManager;
use Illuminate\Http\Request;
use Throwable;

class BackupController extends Controller
{
    public function __construct(private BackupManager $backups)
    {
    }

    public function index()
    {
        return view('admin.backups.index', ['backups' => $this->backups->list()]);
    }

    public function store()
    {
        try {
            $name = $this->backups->create('manual');
            $this->backups->prune(max((int) config('app.backup_keep', 7), 1));
        } catch (Throwable $e) {
            report($e);

            return back()->withErrors(['backup' => 'Backup gagal: ' . $e->getMessage()]);
        }

        Audit::log('backup_created', 'backup', "Backup manual dibuat ({$name})");

        return back()->with('success', "Backup berhasil dibuat: {$name}");
    }

    public function download(string $name)
    {
        try {
            $path = $this->backups->path($name);
        } catch (Throwable) {
            abort(404);
        }

        Audit::log('backup_downloaded', 'backup', "Backup diunduh ({$name})");

        return response()->download($path);
    }

    public function restore(Request $request, string $name)
    {
        $request->validate([
            'confirmation' => 'required|in:RESTORE',
            'password'     => 'required|current_password',
        ], [
            'confirmation.in'          => 'Ketik RESTORE (huruf besar) untuk konfirmasi.',
            'password.current_password' => 'Password Anda salah.',
        ]);

        try {
            $result = $this->backups->restore($name);
        } catch (Throwable $e) {
            report($e);

            return back()->withErrors(['backup' => 'Restore gagal: ' . $e->getMessage()]);
        }

        // Log ditulis setelah restore supaya tidak ikut tertimpa isi backup
        Audit::log('backup_restored', 'backup', "Restore dari {$name} (backup pengaman: {$result['safety_backup']})");

        return back()->with('success', "Restore selesai dari {$name}. Backup pengaman sebelum restore: {$result['safety_backup']}");
    }

    public function destroy(string $name)
    {
        try {
            $this->backups->delete($name);
        } catch (Throwable) {
            abort(404);
        }

        Audit::log('backup_deleted', 'backup', "Backup dihapus ({$name})");

        return back()->with('success', 'Backup dihapus.');
    }
}
