<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $logs = AuditLog::query()
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->when($request->filled('event'), fn ($q) => $q->where('event', $request->event))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . $request->q . '%';
                $q->where(fn ($w) => $w->where('description', 'like', $term)
                    ->orWhere('user_email', 'like', $term)
                    ->orWhere('ip_address', 'like', $term));
            })
            ->when($request->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $request->from))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $request->to))
            ->latest('id')
            ->paginate(25)
            ->withQueryString();

        $events = AuditLog::query()->select('event')->distinct()->orderBy('event')->pluck('event');

        return view('admin.audit.index', [
            'logs'       => $logs,
            'categories' => AuditLog::CATEGORIES,
            'events'     => $events,
        ]);
    }

    /** Export CSV untuk keperluan laporan / bukti audit. */
    public function export(Request $request)
    {
        $filename = 'audit-log-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($request) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Waktu', 'User', 'Kategori', 'Event', 'Deskripsi', 'Objek', 'IP', 'Perubahan']);

            AuditLog::query()
                ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
                ->orderBy('id')
                ->chunk(500, function ($rows) use ($out) {
                    foreach ($rows as $log) {
                        fputcsv($out, [
                            $log->created_at,
                            $log->user_email,
                            $log->category,
                            $log->event,
                            self::safeCell($log->description),
                            $log->subject_type ? "{$log->subject_type} #{$log->subject_id}" : '',
                            $log->ip_address,
                            self::safeCell(json_encode($log->changes, JSON_UNESCAPED_UNICODE)),
                        ]);
                    }
                });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    /** Cegah CSV/formula injection saat file dibuka di Excel. */
    private static function safeCell(?string $value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $value) ? "'" . $value : $value;
    }
}
