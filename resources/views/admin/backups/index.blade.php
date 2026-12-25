@extends('admin.layout')

@section('page_title', 'Backup & Restore')

@section('content')
@include('admin.partials.alerts')

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h3 class="text-2xl font-medium text-[#0B2530] font-serif-luxury tracking-wide">Backup & Restore</h3>
        <p class="text-xs text-gray-400 font-light mt-1">
            Backup berisi database + foto yang di-upload. Otomatis dibuat setiap hari jam 02:00 (jika cron aktif),
            menyimpan {{ config('app.backup_keep') }} file terbaru. Unduh berkala dan simpan di luar server (mis. Google Drive).
        </p>
    </div>
    <form action="{{ route('admin.backups.store') }}" method="POST">
        @csrf
        <button type="submit" class="inline-flex items-center gap-2 bg-[#0B2530] text-[#C2A878] px-4 py-2.5 rounded-xl text-xs font-semibold hover:bg-opacity-90 transition">
            + Buat Backup Sekarang
        </button>
    </form>
</div>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-x-auto">
    <table class="w-full text-left text-xs">
        <thead>
            <tr class="border-b border-gray-100 text-[10px] text-gray-400 uppercase tracking-wider">
                <th class="px-5 py-3">File</th>
                <th class="px-3 py-3">Dibuat</th>
                <th class="px-3 py-3">Ukuran</th>
                <th class="px-5 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50 align-top">
            @forelse ($backups as $backup)
                <tr>
                    <td class="px-5 py-3 font-medium text-gray-700">{{ $backup['name'] }}</td>
                    <td class="px-3 py-3 text-gray-500">{{ \Illuminate\Support\Carbon::createFromTimestamp($backup['created_at'])->timezone(config('app.timezone'))->format('d M Y H:i') }}</td>
                    <td class="px-3 py-3 text-gray-500">{{ number_format($backup['size'] / 1024 / 1024, 2) }} MB</td>
                    <td class="px-5 py-3 text-right whitespace-nowrap">
                        <a href="{{ route('admin.backups.download', $backup['name']) }}" class="text-sky-600 font-medium">Unduh</a>

                        <details class="inline-block ml-3 text-left">
                            <summary class="text-amber-600 font-medium cursor-pointer inline">Restore</summary>
                            <form action="{{ route('admin.backups.restore', $backup['name']) }}" method="POST"
                                  class="absolute right-10 mt-2 w-72 bg-white border border-amber-200 rounded-xl shadow-xl p-4 space-y-3 z-10">
                                @csrf
                                <p class="text-[11px] text-gray-600 whitespace-normal">
                                    Semua konten, kamar, user, dan foto akan <strong>diganti</strong> dengan isi backup ini.
                                    Backup pengaman otomatis dibuat sebelum restore.
                                </p>
                                <input type="text" name="confirmation" placeholder="Ketik RESTORE" autocomplete="off"
                                       class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3 py-2">
                                <input type="password" name="password" placeholder="Password Anda" autocomplete="current-password"
                                       class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3 py-2">
                                <button type="submit" class="w-full bg-amber-600 text-white py-2 rounded-lg font-semibold">Restore Sekarang</button>
                            </form>
                        </details>

                        <form action="{{ route('admin.backups.destroy', $backup['name']) }}" method="POST" class="inline"
                              onsubmit="return confirm('Hapus backup {{ $backup['name'] }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ml-3 text-red-500 font-medium">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-5 py-10 text-center text-gray-400">Belum ada backup. Klik "Buat Backup Sekarang".</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6 bg-sky-50 border border-sky-100 rounded-2xl p-5 text-xs text-sky-900 space-y-1">
    <p class="font-semibold">Lewat SSH (cPanel → Terminal):</p>
    <p><code>php artisan backup:run</code> — buat backup</p>
    <p><code>php artisan backup:restore</code> — pilih & pulihkan backup</p>
</div>
@endsection
