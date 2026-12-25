@extends('admin.layout')

@section('page_title', $user->exists ? 'Edit Akun' : 'Tambah Akun')

@section('content')
@include('admin.partials.alerts')

<div class="max-w-2xl bg-white rounded-3xl p-8 border border-gray-100 shadow-sm">
    <div class="flex justify-between items-start mb-6">
        <div>
            <h3 class="text-xl font-medium text-[#0B2530] font-serif-luxury">{{ $user->exists ? 'Edit ' . $user->email : 'Akun Baru' }}</h3>
            <p class="text-xs text-gray-400 mt-1">
                {{ $user->exists ? 'Kosongkan password jika tidak ingin mereset.' : 'User akan diminta mengganti password saat login pertama.' }}
            </p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="text-xs text-gray-500 hover:underline">← Kembali</a>
    </div>

    <form action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST" class="space-y-5">
        @csrf
        @if ($user->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Nama</label>
                <input type="text" name="name" required maxlength="100" value="{{ old('name', $user->name) }}"
                       class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-[#C2A878]">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Email</label>
                <input type="email" name="email" required value="{{ old('email', $user->email) }}"
                       class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-[#C2A878]">
            </div>
        </div>

        <div>
            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">Role</label>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach ($roles as $value => $label)
                    <label class="flex items-center gap-3 p-3 border border-gray-200 rounded-xl cursor-pointer text-xs">
                        <input type="radio" name="role" value="{{ $value }}" {{ old('role', $user->role ?? 'staff') === $value ? 'checked' : '' }}>
                        <span class="font-semibold text-gray-700">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        @if ($user->exists)
            <label class="flex items-center gap-2 text-xs text-gray-700">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                Akun aktif (bisa login)
            </label>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">{{ $user->exists ? 'Reset Password (opsional)' : 'Password Sementara' }}</label>
                <input type="password" name="password" autocomplete="new-password" {{ $user->exists ? '' : 'required' }}
                       class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-[#C2A878]">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Ulangi Password</label>
                <input type="password" name="password_confirmation" autocomplete="new-password" {{ $user->exists ? '' : 'required' }}
                       class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-[#C2A878]">
            </div>
        </div>
        <p class="text-[10px] text-gray-400 -mt-2">Minimal 10 karakter, huruf besar, huruf kecil, dan angka.</p>

        <button type="submit" class="bg-[#0B2530] text-[#C2A878] px-6 py-3 rounded-xl text-xs font-semibold tracking-wider uppercase hover:bg-opacity-90 transition">
            {{ $user->exists ? 'Simpan Perubahan' : 'Buat Akun' }}
        </button>
    </form>
</div>
@endsection
