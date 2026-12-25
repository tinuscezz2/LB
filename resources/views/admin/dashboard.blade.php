@extends('admin.layout')

@section('page_title', 'Overview')

@section('content')
@if (session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium px-4 py-3 rounded-xl">
        {{ session('success') }}
    </div>
@endif

<div class="flex justify-between items-center mb-10">
    <div>
        <h3 class="text-xs text-gray-400 font-medium uppercase tracking-wider">Overview</h3>
        <p class="text-lg font-semibold text-gray-800 mt-1">Welcome back, {{ auth()->user()->name ?? 'Admin' }}!</p>
    </div>
    <a href="{{ route('home') }}" target="_blank" class="text-xs text-sky-600 font-medium">Lihat website ↗</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex justify-between items-center">
        <div>
            <p class="text-xs text-gray-400 font-medium uppercase tracking-wider">Total Rooms</p>
            <h3 class="text-3xl font-extrabold text-gray-900 mt-1.5">{{ $stats['total_rooms'] }}</h3>
            <p class="text-xs text-gray-400 mt-2 font-light">
                {{ $stats['sea_rooms'] }} atas laut · {{ $stats['land_rooms'] }} darat
            </p>
        </div>
        <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center text-gray-400">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex justify-between items-center">
        <div>
            <p class="text-xs text-gray-400 font-medium uppercase tracking-wider">Room Status</p>
            <h3 class="text-3xl font-extrabold text-gray-900 mt-1.5">{{ $stats['available_rooms'] }} <span class="text-sm font-medium text-gray-400">available</span></h3>
            <p class="text-xs mt-2 font-light {{ $stats['maintenance_rooms'] ? 'text-amber-600' : 'text-gray-400' }}">
                {{ $stats['maintenance_rooms'] }} under maintenance
            </p>
        </div>
        <div class="w-12 h-12 bg-emerald-50 rounded-full flex items-center justify-center text-emerald-500">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        </div>
    </div>

    <div class="p-6 rounded-2xl bg-[#0B2530] text-white shadow-xl">
        <p class="text-xs text-white/70 font-medium uppercase tracking-wider">WhatsApp Reservasi</p>
        <h3 class="text-xl font-bold mt-1.5">{{ $contact?->whatsapp_1 ?: 'Belum diisi' }}</h3>
        <p class="text-xs text-white/50 mt-1 font-light">{{ $contact?->email_address ?: 'Email belum diisi' }}</p>
        <a href="{{ route('admin.contact') }}" class="inline-block mt-3 text-[11px] text-[#C2A878] font-semibold">Ubah Contact Info →</a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm lg:col-span-2">
        <h4 class="text-lg font-semibold text-gray-800 mb-6">Recent Edits</h4>

        @if ($recentEdits->isEmpty())
            <p class="text-sm text-gray-400">Belum ada perubahan konten.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-gray-100 text-xs text-gray-400 uppercase font-semibold">
                            <th class="pb-4 pr-3 pl-1">Update</th>
                            <th class="pb-4 px-3">Terakhir Diubah</th>
                            <th class="pb-4 pl-3 text-right"></th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-gray-50">
                        @foreach ($recentEdits as $edit)
                            <tr>
                                <td class="py-4 pr-3 pl-1 font-medium text-gray-800">
                                    {{ $edit['label'] }}
                                    <span class="block text-xs text-gray-400 font-light mt-0.5">{{ $edit['detail'] }}</span>
                                </td>
                                <td class="py-4 px-3 text-gray-500">{{ $edit['at']->diffForHumans() }}</td>
                                <td class="py-4 pl-3 text-right">
                                    <a href="{{ $edit['url'] }}" class="text-xs text-sky-600 font-medium">Edit →</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="space-y-6">
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <h4 class="text-md font-semibold text-gray-800 mb-4">Kelengkapan Website</h4>
            <ul class="space-y-3 text-sm">
                @foreach ($checklist as $item)
                    <li class="flex items-center justify-between gap-3">
                        <span class="flex items-center gap-2 {{ $item['done'] ? 'text-gray-700' : 'text-gray-400' }}">
                            <span class="{{ $item['done'] ? 'text-emerald-500' : 'text-amber-500' }}">{{ $item['done'] ? '✔' : '•' }}</span>
                            {{ $item['label'] }}
                        </span>
                        @unless ($item['done'])
                            <a href="{{ $item['url'] }}" class="text-xs text-sky-600 font-medium shrink-0">Isi →</a>
                        @endunless
                    </li>
                @endforeach
            </ul>
        </div>

        @if ($security)
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm text-sm">
                <h4 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Keamanan (24 jam)</h4>
                <div class="flex justify-between py-1.5 border-b border-gray-50">
                    <span class="text-gray-500">Login gagal</span>
                    <span class="font-medium {{ $security['failed_logins_24h'] ? 'text-amber-600' : 'text-gray-700' }}">{{ $security['failed_logins_24h'] }}</span>
                </div>
                <div class="flex justify-between py-1.5 border-b border-gray-50">
                    <span class="text-gray-500">Akun terkunci</span>
                    <span class="font-medium {{ $security['lockouts_24h'] ? 'text-red-600' : 'text-gray-700' }}">{{ $security['lockouts_24h'] }}</span>
                </div>
                <div class="flex justify-between py-1.5">
                    <span class="text-gray-500">Backup terakhir</span>
                    <span class="font-medium text-gray-700">{{ $security['latest_backup']?->diffForHumans() ?? 'Belum ada' }}</span>
                </div>
                <a href="{{ route('admin.audit.index') }}" class="inline-block mt-3 text-xs text-sky-600 font-medium">Buka Audit Log →</a>
            </div>
        @endif

        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <h4 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Quick Links</h4>
            <div class="grid grid-cols-2 gap-2 text-xs font-semibold">
                <a href="{{ route('admin.content') }}" class="text-center py-2.5 rounded-lg bg-gray-50 hover:bg-gray-100 text-gray-700">Home Content</a>
                <a href="{{ route('admin.about') }}" class="text-center py-2.5 rounded-lg bg-gray-50 hover:bg-gray-100 text-gray-700">About Us</a>
                <a href="{{ route('admin.rooms.create') }}" class="text-center py-2.5 rounded-lg bg-gray-50 hover:bg-gray-100 text-gray-700">+ Tambah Kamar</a>
                <a href="{{ route('admin.contact') }}" class="text-center py-2.5 rounded-lg bg-gray-50 hover:bg-gray-100 text-gray-700">Contact Info</a>
            </div>
        </div>
    </div>
</div>
@endsection
