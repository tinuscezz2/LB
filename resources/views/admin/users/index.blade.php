@extends('admin.layout')

@section('page_title', 'Users & Role')

@section('content')
@include('admin.partials.alerts')

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
    <div>
        <h3 class="text-2xl font-medium text-[#0B2530] font-serif-luxury tracking-wide">Akun Pengelola Website</h3>
        <p class="text-xs text-gray-400 font-light mt-1">
            <strong>Admin</strong>: akses penuh termasuk user, audit log, dan backup.
            <strong>Staff</strong>: hanya kelola konten, kamar, dan contact info.
        </p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-2 bg-[#0B2530] text-white px-4 py-2.5 rounded-xl text-xs font-semibold hover:bg-opacity-90 transition">+ Tambah Akun</a>
</div>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead>
            <tr class="border-b border-gray-100 text-[10px] text-gray-400 uppercase tracking-wider">
                <th class="px-6 py-4">Nama / Email</th>
                <th class="px-4 py-4">Role</th>
                <th class="px-4 py-4">Status</th>
                <th class="px-4 py-4">Login Terakhir</th>
                <th class="px-6 py-4 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @foreach ($users as $user)
                <tr>
                    <td class="px-6 py-4">
                        <span class="block font-semibold text-gray-800 text-xs">
                            {{ $user->name }}
                            @if ($user->is(auth()->user())) <span class="text-[10px] text-gray-400 font-normal">(Anda)</span> @endif
                        </span>
                        <span class="block text-[11px] text-gray-400">{{ $user->email }}</span>
                    </td>
                    <td class="px-4 py-4">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $user->isAdmin() ? 'bg-[#0B2530] text-[#C2A878]' : 'bg-sky-50 text-sky-700' }}">
                            {{ $user->isAdmin() ? 'ADMIN' : 'STAFF' }}
                        </span>
                    </td>
                    <td class="px-4 py-4 text-xs">
                        @if ($user->is_active)
                            <span class="text-emerald-600 font-medium">● Aktif</span>
                        @else
                            <span class="text-gray-400 font-medium">○ Nonaktif</span>
                        @endif
                        @if ($user->must_change_password)
                            <span class="block text-[10px] text-amber-600">Wajib ganti password</span>
                        @endif
                    </td>
                    <td class="px-4 py-4 text-xs text-gray-500">
                        {{ $user->last_login_at?->diffForHumans() ?? 'Belum pernah' }}
                        @if ($user->last_login_ip)<span class="block text-[10px] text-gray-400">{{ $user->last_login_ip }}</span>@endif
                    </td>
                    <td class="px-6 py-4 text-right whitespace-nowrap">
                        <a href="{{ route('admin.users.edit', $user) }}" class="text-xs text-sky-600 font-medium">Edit</a>
                        @unless ($user->is(auth()->user()))
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Hapus akun {{ $user->email }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-3 text-xs text-red-500 font-medium">Hapus</button>
                            </form>
                        @endunless
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
