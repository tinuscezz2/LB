@extends('admin.layout')

@section('page_title', 'Room Management')

@section('content')
<!-- Flash Alert Success -->
@if(session('success'))
    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold rounded-2xl flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
        <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800 transition">✕</button>
    </div>
@endif

<!-- Page Header & Action -->
<div class="flex items-center justify-between mb-8">
    <div class="flex items-baseline gap-3">
        <h1 class="text-3xl font-serif text-[#0B2530] font-normal">Room Management</h1>
        <span class="text-gray-300 font-light">|</span>
        <p class="text-xs text-gray-400 font-light">Property Inventory & Availability</p>
    </div>
    
    <!-- Tombol Add New Room -->
    <a href="{{ route('admin.rooms.create') }}" class="inline-flex items-center gap-2 bg-[#0B2530] text-white px-4 py-2.5 rounded-xl text-xs font-semibold hover:bg-opacity-90 transition shadow-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Add New Room
    </a>
</div>

<!-- Category Tabs & Filter Bar -->
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <!-- Category Tabs -->
    <div class="bg-gray-200/60 p-1 rounded-2xl flex items-center gap-1">
        <a href="{{ route('admin.rooms', ['category' => 'Kamar Atas Laut']) }}" 
        class="px-5 py-2 rounded-xl text-[11px] font-bold tracking-wider uppercase transition {{ request('category', 'Kamar Atas Laut') == 'Kamar Atas Laut' ? 'bg-[#0B2530] text-white shadow-sm' : 'text-gray-500 hover:text-gray-800' }}">
            Kamar Atas Laut
        </a>
        <a href="{{ route('admin.rooms', ['category' => 'Kamar Darat']) }}" 
        class="px-5 py-2 rounded-xl text-[11px] font-bold tracking-wider uppercase transition {{ request('category') == 'Kamar Darat' ? 'bg-[#0B2530] text-white shadow-sm' : 'text-gray-500 hover:text-gray-800' }}">
            Kamar Darat
        </a>
    </div>

    <!-- Search & Filter Controls -->
    <!-- FILTER FORM START -->
    <form action="{{ route('admin.rooms') }}" method="GET" class="flex items-center gap-3">
        <input type="hidden" name="category" value="{{ request('category', 'Kamar Atas Laut') }}">
        <!-- Search Input -->
        <div class="relative">
            <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input 
                type="text" 
                name="search" 
                value="{{ request('search') }}" 
                placeholder="Search rooms..." 
                class="bg-gray-100/70 border-none rounded-xl pl-10 pr-4 py-2 text-xs text-gray-700 placeholder-gray-400 focus:bg-white focus:ring-1 focus:ring-[#0B2530] outline-none transition w-52"
            >
        </div>

        <!-- Room Type Select -->
        <div class="relative">
            <select 
                name="type" 
                onchange="this.form.submit()" 
                class="appearance-none bg-gray-100/70 border-none rounded-xl pl-4 pr-9 py-2 text-xs font-medium text-gray-600 focus:bg-white focus:ring-1 focus:ring-[#0B2530] outline-none transition cursor-pointer"
            >
                <option value="">All Room Types</option>
                <option value="Basic Room" {{ request('type') == 'Basic Room' ? 'selected' : '' }}>Basic Room</option>
                <option value="Standard room" {{ request('type') == 'Standard room' ? 'selected' : '' }}>Standard Room</option>
                <option value="Deluxe Room" {{ request('type') == 'Deluxe Room' ? 'selected' : '' }}>Deluxe Room</option>
                <option value="Suite room" {{ request('type') == 'Suite room' ? 'selected' : '' }}>Suite Room</option>
                <option value="Executive room" {{ request('type') == 'Executive room' ? 'selected' : '' }}>Executive Room</option>
            </select>
            <svg class="w-3.5 h-3.5 text-gray-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
            </svg>
        </div>

        <!-- Status Select -->
        <div class="relative">
            <select 
                name="status" 
                onchange="this.form.submit()" 
                class="appearance-none bg-gray-100/70 border-none rounded-xl pl-4 pr-9 py-2 text-xs font-medium text-gray-600 focus:bg-white focus:ring-1 focus:ring-[#0B2530] outline-none transition cursor-pointer"
            >
                <option value="">All Statuses</option>
                <option value="Available" {{ request('status') == 'Available' ? 'selected' : '' }}>Available</option>
                <option value="Under Maintenance" {{ request('status') == 'Under Maintenance' ? 'selected' : '' }}>Under Maintenance</option>
            </select>
            <svg class="w-3.5 h-3.5 text-gray-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
            </svg>
        </div>

        <!-- Clear Filter Button (Muncul Jika Ada Filter Aktif) -->
        @if(request('search') || request('type') || request('status'))
            <a href="{{ route('admin.rooms', ['category' => request('category', 'Kamar Atas Laut')]) }}" class="text-xs text-red-500 hover:underline font-medium flex items-center gap-1">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                Reset
            </a>
        @endif
    </form>
</div>

<!-- Table Card Container -->
<div class="bg-white rounded-2xl border border-gray-100/80 shadow-sm overflow-hidden mb-8">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-gray-100 text-[10px] text-gray-400 uppercase font-bold tracking-wider bg-gray-50/50">
                    <th class="py-3.5 pl-6 pr-4">Room Details</th>
                    <th class="py-3.5 px-4">Type</th>
                    <th class="py-3.5 px-4">Base Price</th>
                    <th class="py-3.5 px-4">Features</th>
                    <th class="py-3.5 pr-6 pl-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="text-xs divide-y divide-gray-50">
                @forelse($rooms as $room)
                <tr class="hover:bg-gray-50/40 transition">
                    <!-- Room Details -->
                    <td class="py-4 pl-6 pr-4">
                        <div class="flex items-center gap-3">
                            <div class="w-14 h-10 bg-gray-100 rounded-lg overflow-hidden shrink-0 shadow-inner">
                                <img src="{{ $room->image ? asset('storage/' . $room->image) : 'https://via.placeholder.com/150' }}" class="w-full h-full object-cover" alt="{{ $room->name }}">
                            </div>
                            <div>
                                <span class="block font-bold text-gray-800 text-xs">{{ $room->name }}</span>
                                <span class="block text-[10px] text-gray-400 font-light mt-0.5">{{ $room->code }}</span>
                            </div>
                        </div>
                    </td>

                    <!-- Type -->
                    <td class="py-4 px-4">
                        <span class="px-3 py-1 bg-amber-100/60 text-amber-800 font-medium rounded-full text-[10px]">{{ $room->type }}</span>
                    </td>

                    <!-- Base Price -->
                    <td class="py-4 px-4">
                        <span class="font-bold text-gray-800 text-xs">Rp {{ number_format($room->price, 0, ',', '.') }}</span>
                        <span class="text-[10px] text-gray-400 font-light"> / night</span>
                    </td>

                    <!-- Features -->
                    <td class="py-4 px-4">
                        <div class="flex items-center gap-2 flex-wrap">
                            @php
                                $featuresList = is_array($room->features) ? $room->features : (json_decode($room->features, true) ?? []);
                            @endphp
                            
                            @foreach($featuresList as $feature)
                                <div class="text-[#2C7A7B]" title="{{ ucfirst(str_replace('_', ' ', $feature)) }}">
                                    @switch(strtolower(trim($feature)))
                                        {{-- Free WiFi --}}
                                        @case('wifi')
                                        @case('free wifi')
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071a10.5 10.5 0 0114.14 0M1.414 6.586a16.5 16.5 0 0121.172 0" /></svg>
                                            @break

                                        {{-- Sea View --}}
                                        @case('sea_view')
                                        @case('sea view')
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2 6c.6 0 1.2.2 1.7.6l1.3 1.1c1 .8 2.4.8 3.4 0l1.2-1.1c1-.8 2.4-.8 3.4 0l1.2 1.1c1 .8 2.4.8 3.4 0l1.3-1.1c.5-.4 1.1-.6 1.7-.6M2 12c.6 0 1.2.2 1.7.6l1.3 1.1c1 .8 2.4.8 3.4 0l1.2-1.1c1-.8 2.4-.8 3.4 0l1.2 1.1c1 .8 2.4.8 3.4 0l1.3-1.1c.5-.4 1.1-.6 1.7-.6" /></svg>
                                            @break

                                        {{-- Air Conditioning --}}
                                        @case('ac')
                                        @case('air conditioning')
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2v20m10-10H2m15.5-5.5L16 8m3.5 8.5L16 16m-8-8L4.5 6.5M8 16l-3.5 3.5" /></svg>
                                            @break

                                        {{-- TV / Smart TV --}}
                                        @case('tv')
                                        @case('smart tv')
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                            @break

                                        {{-- Private Balcony --}}
                                        @case('balcony')
                                        @case('private balcony')
                                            <span class="text-[9px] font-bold border border-[#2C7A7B] px-1 rounded uppercase">BA</span>
                                            @break

                                        {{-- King Size Bed --}}
                                        @case('king_bed')
                                        @case('king size bed')
                                            <span class="text-[9px] font-bold border border-[#2C7A7B] px-1 rounded uppercase">KI</span>
                                            @break

                                        {{-- Mini Bar --}}
                                        @case('mini_bar')
                                        @case('mini bar')
                                            <span class="text-[9px] font-bold border border-[#2C7A7B] px-1 rounded uppercase">MI</span>
                                            @break

                                        {{-- Kitchenette / Kitchen --}}
                                        @case('kitchen')
                                        @case('kitchenette')
                                            <span class="text-[9px] font-bold border border-[#2C7A7B] px-1 rounded uppercase">KT</span>
                                            @break

                                        {{-- Default jika ada teks lain --}}
                                        @default
                                            <span class="text-[9px] font-bold uppercase border border-[#2C7A7B] px-1 rounded">{{ substr($feature, 0, 2) }}</span>
                                    @endswitch
                                </div>
                            @endforeach
                        </div>
                    </td>

                    <!-- Status -->

                    <!-- Actions -->
                    <td class="py-4 pr-6 pl-4 text-center">
                        <div class="flex justify-center gap-2">
                            <!-- Link Edit SVG -->
                            <a href="{{ route('admin.rooms.edit', $room->id) }}" class="p-1.5 text-gray-400 hover:text-[#0B2530] transition" title="Edit Room">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                </svg>
                            </a>
                            
                            <!-- Form Hapus SVG -->
                            <form action="{{ route('admin.rooms.destroy', $room->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kamar ini?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 transition" title="Delete Room">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-8 text-center text-gray-400 text-xs">Belum ada kamar yang ditambahkan. Silakan klik "Add New Room".</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Bottom Metric Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Total Rooms -->
    <div class="bg-white p-5 rounded-2xl border border-gray-100/80 shadow-sm flex items-center gap-4">
        <div class="w-10 h-10 bg-sky-100/70 text-sky-600 rounded-xl flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h4m-4 0v-4m0 4h4m-4-4l-4 4m4-4l4 4"/>
            </svg>
        </div>
        <div>
            <p class="text-[9px] text-gray-400 font-bold uppercase tracking-wider">Total Rooms</p>
            <h3 class="text-xl font-serif text-gray-800 font-bold mt-0.5">{{ $rooms->count() }}</h3>
        </div>
    </div>
    
    <!-- Active Listings -->
    <div class="bg-white p-5 rounded-2xl border border-gray-100/80 shadow-sm flex items-center gap-4">
        <div class="w-10 h-10 bg-amber-100/70 text-amber-700 rounded-xl flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div>
            <p class="text-[9px] text-gray-400 font-bold uppercase tracking-wider">Active Listings</p>
            <h3 class="text-xl font-serif text-gray-800 font-bold mt-0.5">{{ $rooms->where('status', 'Available')->count() }}</h3>
        </div>
    </div>
</div>
@endsection