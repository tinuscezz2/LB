@extends('admin.layout')

@section('page_title', 'Ganti Password')

@section('content')
@include('admin.partials.alerts')

<div class="max-w-lg bg-white rounded-3xl p-8 border border-gray-100 shadow-sm">
    <h3 class="text-xl font-medium text-[#0B2530] font-serif-luxury">Ganti Password</h3>
    <p class="text-xs text-gray-400 mt-1 mb-6">Minimal 10 karakter, kombinasi huruf besar, huruf kecil, dan angka. Setelah diganti, sesi login di perangkat lain akan diputus.</p>

    <form action="{{ route('admin.password.update') }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        @foreach ([
            'current_password'      => 'Password Saat Ini',
            'password'              => 'Password Baru',
            'password_confirmation' => 'Ulangi Password Baru',
        ] as $field => $label)
            <div>
                <label for="{{ $field }}" class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">{{ $label }}</label>
                <input type="password" id="{{ $field }}" name="{{ $field }}" required
                       autocomplete="{{ $field === 'current_password' ? 'current-password' : 'new-password' }}"
                       class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-[#C2A878]">
            </div>
        @endforeach

        <button type="submit" class="w-full bg-[#0B2530] text-[#C2A878] py-3 rounded-xl text-xs font-semibold tracking-wider uppercase hover:bg-opacity-90 transition">
            Simpan Password Baru
        </button>
    </form>
</div>
@endsection
