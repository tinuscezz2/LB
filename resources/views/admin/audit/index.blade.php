@extends('admin.layout')

@section('page_title', 'Audit Log')

@section('content')
@php
    $eventColors = [
        'login' => 'bg-emerald-50 text-emerald-700',
        'logout' => 'bg-gray-100 text-gray-600',
        'login_failed' => 'bg-amber-50 text-amber-700',
        'lockout' => 'bg-red-50 text-red-600',
        'login_blocked' => 'bg-red-50 text-red-600',
        'forced_logout' => 'bg-red-50 text-red-600',
        'created' => 'bg-sky-50 text-sky-700',
        'updated' => 'bg-indigo-50 text-indigo-700',
        'deleted' => 'bg-red-50 text-red-600',
    ];
@endphp

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h3 class="text-2xl font-medium text-[#0B2530] font-serif-luxury tracking-wide">Audit Trail</h3>
        <p class="text-xs text-gray-400 font-light mt-1">Catatan siapa melakukan apa, kapan, dan dari IP mana. Log tidak bisa diedit dari website.</p>
    </div>
    <a href="{{ route('admin.audit.export', request()->only('category')) }}" class="inline-flex items-center gap-2 bg-white border border-gray-200 text-gray-700 px-4 py-2.5 rounded-xl text-xs font-semibold hover:bg-gray-50">Export CSV</a>
</div>

<form method="GET" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 mb-6 grid grid-cols-2 md:grid-cols-6 gap-3 text-xs">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari email, IP, deskripsi…" class="col-span-2 bg-gray-50 border border-gray-200 rounded-lg px-3 py-2">
    <select name="category" class="bg-gray-50 border border-gray-200 rounded-lg px-3 py-2">
        <option value="">Semua kategori</option>
        @foreach ($categories as $key => $label)
            <option value="{{ $key }}" @selected(request('category') === $key)>{{ $label }}</option>
        @endforeach
    </select>
    <select name="event" class="bg-gray-50 border border-gray-200 rounded-lg px-3 py-2">
        <option value="">Semua event</option>
        @foreach ($events as $event)
            <option value="{{ $event }}" @selected(request('event') === $event)>{{ $event }}</option>
        @endforeach
    </select>
    <input type="date" name="from" value="{{ request('from') }}" class="bg-gray-50 border border-gray-200 rounded-lg px-3 py-2" title="Dari tanggal">
    <div class="flex gap-2">
        <input type="date" name="to" value="{{ request('to') }}" class="flex-1 bg-gray-50 border border-gray-200 rounded-lg px-3 py-2" title="Sampai tanggal">
        <button class="bg-[#0B2530] text-white px-3 rounded-lg font-semibold">Cari</button>
    </div>
</form>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-x-auto">
    <table class="w-full text-left text-xs">
        <thead>
            <tr class="border-b border-gray-100 text-[10px] text-gray-400 uppercase tracking-wider">
                <th class="px-5 py-3">Waktu</th>
                <th class="px-3 py-3">User</th>
                <th class="px-3 py-3">Event</th>
                <th class="px-3 py-3">Deskripsi</th>
                <th class="px-5 py-3">IP</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50 align-top">
            @forelse ($logs as $log)
                <tr>
                    <td class="px-5 py-3 whitespace-nowrap text-gray-500">
                        {{ $log->created_at->format('d M Y H:i:s') }}
                    </td>
                    <td class="px-3 py-3 text-gray-700">{{ $log->user_email ?? '—' }}</td>
                    <td class="px-3 py-3">
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $eventColors[$log->event] ?? 'bg-gray-100 text-gray-600' }}">{{ $log->event }}</span>
                        <span class="block text-[10px] text-gray-400 mt-1">{{ $categories[$log->category] ?? $log->category }}</span>
                    </td>
                    <td class="px-3 py-3 text-gray-700">
                        {{ $log->description }}
                        @if ($log->changes && $log->event === 'updated')
                            <details class="mt-1">
                                <summary class="text-[10px] text-sky-600 cursor-pointer">Lihat perubahan ({{ count($log->changes) }} field)</summary>
                                <table class="mt-2 text-[11px]">
                                    @foreach ($log->changes as $field => $change)
                                        <tr>
                                            <td class="pr-3 py-0.5 font-semibold text-gray-500 align-top">{{ $field }}</td>
                                            <td class="py-0.5">
                                                <span class="text-red-500 line-through">{{ is_array($change['old'] ?? null) ? json_encode($change['old']) : \Illuminate\Support\Str::limit((string) ($change['old'] ?? '∅'), 80) }}</span>
                                                →
                                                <span class="text-emerald-600">{{ is_array($change['new'] ?? null) ? json_encode($change['new']) : \Illuminate\Support\Str::limit((string) ($change['new'] ?? '∅'), 80) }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </table>
                            </details>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-gray-500 whitespace-nowrap" title="{{ $log->user_agent }}">{{ $log->ip_address }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-10 text-center text-gray-400">Belum ada catatan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $logs->links() }}</div>
@endsection
