<?php

namespace App\Http\Controllers;

use App\Models\AboutContent;
use App\Models\AuditLog;
use App\Support\BackupManager;
use App\Models\LandingContent;
use App\Models\ResortContent;
use App\Models\Room;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Dashboard admin dengan ringkasan data asli dari database.
     */
    public function dashboard()
    {
        $roomCategories = [
            'laut'  => ['kamar-laut', 'Kamar Atas Laut', 'kamar_laut'],
            'darat' => ['kamar-darat', 'Kamar Darat', 'kamar_darat', 'darat', 'KAMAR DARAT'],
        ];

        $stats = [
            'total_rooms'       => Room::count(),
            'sea_rooms'         => Room::whereIn('category', $roomCategories['laut'])->count(),
            'land_rooms'        => Room::whereIn('category', $roomCategories['darat'])->count(),
            'available_rooms'   => Room::where('status', 'Available')->count(),
            'maintenance_rooms' => Room::where('status', '!=', 'Available')->count(),
        ];

        $landing = LandingContent::first();
        $about   = AboutContent::first();
        $contact = ResortContent::first();

        // Riwayat perubahan terakhir, diambil dari kolom updated_at tiap tabel
        $recentEdits = collect([
            $landing ? ['label' => 'Website Content', 'detail' => 'Halaman Home', 'at' => $landing->updated_at, 'url' => route('admin.content')] : null,
            $about   ? ['label' => 'About Us', 'detail' => 'Halaman Profil', 'at' => $about->updated_at, 'url' => route('admin.about')] : null,
            $contact ? ['label' => 'Contact Info', 'detail' => 'Halaman Contact & WhatsApp', 'at' => $contact->updated_at, 'url' => route('admin.contact')] : null,
        ])->filter()->merge(
            Room::latest('updated_at')->take(5)->get()->map(fn ($room) => [
                'label'  => 'Room: ' . $room->name,
                'detail' => $room->category,
                'at'     => $room->updated_at,
                'url'    => route('admin.rooms.edit', $room->id),
            ])
        )->filter(fn ($row) => $row['at'])
         ->sortByDesc('at')
         ->take(6)
         ->values();

        // Checklist kelengkapan konten yang tampil di website
        $checklist = [
            ['label' => 'Judul & gambar hero Home', 'done' => (bool) ($landing?->hero_title && $landing?->hero_image), 'url' => route('admin.content')],
            ['label' => 'Cerita & misi About Us', 'done' => (bool) ($about?->story_narrative && $about?->mission_statement), 'url' => route('admin.about')],
            ['label' => 'Nomor WhatsApp & email', 'done' => (bool) ($contact?->whatsapp_1 && $contact?->email_address), 'url' => route('admin.contact')],
            ['label' => 'Minimal 1 kamar terdaftar', 'done' => $stats['total_rooms'] > 0, 'url' => route('admin.rooms.create')],
        ];

        // Ringkasan keamanan (hanya ditampilkan untuk admin)
        $security = null;
        if (auth()->user()->isAdmin()) {
            $latestBackup = collect(app(BackupManager::class)->list())->first();
            $security = [
                'failed_logins_24h' => AuditLog::where('event', 'login_failed')->where('created_at', '>=', now()->subDay())->count(),
                'lockouts_24h'      => AuditLog::where('event', 'lockout')->where('created_at', '>=', now()->subDay())->count(),
                'latest_backup'     => $latestBackup ? \Illuminate\Support\Carbon::createFromTimestamp($latestBackup['created_at']) : null,
            ];
            $checklist[] = [
                'label' => 'Backup dalam 7 hari terakhir',
                'done'  => $security['latest_backup'] && $security['latest_backup']->gt(now()->subDays(7)),
                'url'   => route('admin.backups.index'),
            ];
        }

        return view('admin.dashboard', compact('stats', 'recentEdits', 'checklist', 'landing', 'contact', 'security'));
    }

    /**
     * Form Contact Info di admin.
     */
    public function editContact()
    {
        $contact = ResortContent::first() ?? new ResortContent();

        return view('admin.contact', compact('contact'));
    }

    /**
     * Simpan Contact Info. Data ini dipakai di halaman /contact
     * dan semua tombol WhatsApp di website.
     */
    public function updateContact(Request $request)
    {
        $data = $request->validate([
            'location_address' => 'required|string|max:255',
            'whatsapp_1'       => 'required|string|max:30',
            'whatsapp_2'       => 'nullable|string|max:30',
            'whatsapp_3'       => 'nullable|string|max:30',
            'email_address'    => 'required|email|max:255',
            'map_iframe_url'   => 'nullable|string',
        ]);

        // Admin boleh menempel seluruh kode <iframe ...> dari Google Maps,
        // yang disimpan hanya URL di dalam atribut src-nya.
        if (! empty($data['map_iframe_url'])
            && preg_match('/src=["\']([^"\']+)["\']/i', $data['map_iframe_url'], $match)) {
            $data['map_iframe_url'] = $match[1];
        }

        if (! empty($data['map_iframe_url'])
            && ! str_starts_with($data['map_iframe_url'], 'https://www.google.com/maps/embed')) {
            return back()
                ->withInput()
                ->withErrors(['map_iframe_url' => 'Gunakan link embed Google Maps (Bagikan → Sematkan peta), bukan link biasa.']);
        }

        $contact = ResortContent::first() ?? new ResortContent();
        $contact->fill($data)->save();

        return redirect()->route('admin.contact')->with('success', 'Data kontak berhasil diperbarui!');
    }
}
