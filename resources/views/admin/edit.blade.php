@extends('admin.layout')

@section('page_title', 'Edit Room - ' . $room->name)

@section('content')

@if ($errors->any())
    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-xl">
        <div class="flex items-center mb-1">
            <span class="text-xs font-bold text-red-700 uppercase tracking-wider">Gagal Menyimpan Data!</span>
        </div>
        <ul class="list-disc list-inside text-xs text-red-600 space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- FORM START -->
<form action="{{ route('admin.rooms.update', $room->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <!-- Breadcrumbs & Actions -->
    <div class="flex justify-between items-end mb-6">
        <div>
            <div class="flex items-center gap-2 text-[11px] text-gray-400 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:underline">Dashboard</a>
                <span>&rsaquo;</span>
                <a href="{{ route('admin.rooms') }}" class="hover:underline">Room Listings</a>
                <span>&rsaquo;</span>
                <span class="text-gray-600 font-medium">Edit Room</span>
            </div>
            <h1 class="text-2xl font-serif font-bold text-[#0B2530]">
                Edit Room: {{ $room->name }}
            </h1>
            <p class="text-xs text-gray-500 mt-0.5">Manage the details, pricing, and media for this signature suite.</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.rooms') }}" class="px-5 py-2 rounded-lg bg-white border border-gray-300 text-xs font-medium text-gray-700 hover:bg-gray-50 transition shadow-sm">
                Cancel
            </a>
            <button type="submit" class="px-5 py-2 rounded-lg bg-[#0B2530] text-xs font-medium text-white hover:bg-opacity-90 transition shadow-sm">
                Save Changes
            </button>
        </div>
    </div>

    <!-- Main Layout Grid -->
    <div class="grid grid-cols-12 gap-6">

        <!-- LEFT COLUMN (Basic Info, Features, Narrative) -->
        <div class="col-span-12 lg:col-span-8 space-y-6">

            <!-- 1. Basic Information -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100/50">
                <h3 class="text-base font-serif font-bold text-[#0B2530] mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Basic Information
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-[10px] font-bold tracking-wider text-gray-400 uppercase mb-1">Room Name</label>
                        <input type="text" name="name" value="{{ old('name', $room->name) }}" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 text-xs font-medium text-[#0B2530] focus:outline-none focus:border-[#2C7A7B]" />
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold tracking-wider text-gray-400 uppercase mb-1">Room Type</label>
                        <select name="type" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 text-xs font-medium text-[#0B2530] focus:outline-none focus:border-[#2C7A7B] cursor-pointer">
                            <option value="" disabled {{ old('type', $room->type ?? '') == '' ? 'selected' : '' }}>Select Room Type</option>
                            <option value="Basic Room" {{ old('type', $room->type) == 'Basic Room' ? 'selected' : '' }}>Basic Room</option>
                            <option value="Standard room" {{ old('type', $room->type) == 'Standard room' ? 'selected' : '' }}>Standard room</option>
                            <option value="Deluxe Room" {{ old('type', $room->type) == 'Deluxe Room' ? 'selected' : '' }}>Deluxe Room</option>
                            <option value="Suite room" {{ old('type', $room->type) == 'Suite room' ? 'selected' : '' }}>Suite room</option>
                            <option value="Executive room" {{ old('type', $room->type) == 'Executive room' ? 'selected' : '' }}>Executive room</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-bold tracking-wider text-gray-400 uppercase mb-1">Base Price Per Night</label>
                    <div class="relative">
                        <span class="absolute left-3 top-2 text-xs text-gray-400">Rp</span>
                        <input type="number" name="price" value="{{ old('price', $room->price) }}" required class="w-full bg-gray-50 border border-gray-200 rounded-lg pl-8 pr-3 py-2 text-xs font-medium text-[#0B2530] focus:outline-none focus:border-[#2C7A7B]" />
                    </div>
                </div>
            </div>

            <!-- 2. Room Features & Amenities -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100/50 space-y-4">
                <h3 class="text-base font-serif font-bold text-[#0B2530] flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Room Features & Amenities
                </h3>

                @php
                    $roomFeatures = [];
                    if (isset($room) && isset($room->features)) {
                        if (is_array($room->features)) {
                            $roomFeatures = $room->features;
                        } elseif (is_string($room->features) && !empty($room->features)) {
                            $decoded = json_decode($room->features, true);
                            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                                $roomFeatures = $decoded;
                            } else {
                                $roomFeatures = array_map('trim', explode(',', $room->features));
                            }
                        }
                    }
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                    <!-- Free WiFi -->
                    <label class="flex items-center gap-3 p-3 border border-gray-200/80 rounded-2xl cursor-pointer hover:border-[#2C7A7B]/40 transition group">
                        <input type="checkbox" name="features[]" value="Free WiFi" {{ in_array('Free WiFi', old('features', $roomFeatures)) ? 'checked' : '' }} class="hidden peer">
                        <div class="w-8 h-8 rounded-xl bg-[#F4EFE6] text-[#2C7A7B] flex items-center justify-center shrink-0 group-hover:scale-105 transition peer-checked:!bg-[#2C7A7B] peer-checked:!text-white">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071a10.5 10.5 0 0114.14 0M1.414 6.586a16.5 16.5 0 0121.172 0" /></svg>
                        </div>
                        <span class="text-xs font-semibold text-gray-700">Free WiFi</span>
                    </label>

                    <!-- Sea View -->
                    <label class="flex items-center gap-3 p-3 border border-gray-200/80 rounded-2xl cursor-pointer hover:border-[#2C7A7B]/40 transition group">
                        <input type="checkbox" name="features[]" value="Sea View" {{ in_array('Sea View', old('features', $roomFeatures)) ? 'checked' : '' }} class="hidden peer">
                        <div class="w-8 h-8 rounded-xl bg-[#F4EFE6] text-[#2C7A7B] flex items-center justify-center shrink-0 group-hover:scale-105 transition peer-checked:!bg-[#2C7A7B] peer-checked:!text-white">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2 6c.6 0 1.2.2 1.7.6l1.3 1.1c1 .8 2.4.8 3.4 0l1.2-1.1c1-.8 2.4-.8 3.4 0l1.2 1.1c1 .8 2.4.8 3.4 0l1.3-1.1c.5-.4 1.1-.6 1.7-.6M2 12c.6 0 1.2.2 1.7.6l1.3 1.1c1 .8 2.4.8 3.4 0l1.2-1.1c1-.8 2.4-.8 3.4 0l1.2 1.1c1 .8 2.4.8 3.4 0l1.3-1.1c.5-.4 1.1-.6 1.7-.6" /></svg>
                        </div>
                        <span class="text-xs font-semibold text-gray-700">Sea View</span>
                    </label>

                    <!-- Air Conditioning -->
                    <label class="flex items-center gap-3 p-3 border border-gray-200/80 rounded-2xl cursor-pointer hover:border-[#2C7A7B]/40 transition group">
                        <input type="checkbox" name="features[]" value="Air Conditioning" {{ in_array('Air Conditioning', old('features', $roomFeatures)) ? 'checked' : '' }} class="hidden peer">
                        <div class="w-8 h-8 rounded-xl bg-[#F4EFE6] text-[#2C7A7B] flex items-center justify-center shrink-0 group-hover:scale-105 transition peer-checked:!bg-[#2C7A7B] peer-checked:!text-white">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2v20m10-10H2m15.5-5.5L16 8m3.5 8.5L16 16m-8-8L4.5 6.5M8 16l-3.5 3.5" /></svg>
                        </div>
                        <span class="text-xs font-semibold text-gray-700">Air Conditioning</span>
                    </label>

                    <!-- Private Balcony -->
                    <label class="flex items-center gap-3 p-3 border border-gray-200/80 rounded-2xl cursor-pointer hover:border-[#2C7A7B]/40 transition group">
                        <input type="checkbox" name="features[]" value="Private Balcony" {{ in_array('Private Balcony', old('features', $roomFeatures)) ? 'checked' : '' }} class="hidden peer">
                        <div class="w-8 h-8 rounded-xl bg-[#F4EFE6] text-[#2C7A7B] flex items-center justify-center shrink-0 group-hover:scale-105 transition peer-checked:!bg-[#2C7A7B] peer-checked:!text-white">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M3 10h18M5 10v11M9 10v11M13 10v11M17 10v11M4 6h16l-1-3H5L4 6z" /></svg>
                        </div>
                        <span class="text-xs font-semibold text-gray-700">Private Balcony</span>
                    </label>

                    <!-- King Size Bed -->
                    <label class="flex items-center gap-3 p-3 border border-gray-200/80 rounded-2xl cursor-pointer hover:border-[#2C7A7B]/40 transition group">
                        <input type="checkbox" name="features[]" value="King Size Bed" {{ in_array('King Size Bed', old('features', $roomFeatures)) ? 'checked' : '' }} class="hidden peer">
                        <div class="w-8 h-8 rounded-xl bg-[#F4EFE6] text-[#2C7A7B] flex items-center justify-center shrink-0 group-hover:scale-105 transition peer-checked:!bg-[#2C7A7B] peer-checked:!text-white">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7v11m18-11v11M3 14h18M5 11h6a2 2 0 002-2V8a1 1 0 00-1-1H4a1 1 0 00-1 1v1a2 2 0 002 2zm8 0h6a2 2 0 002-2V8a1 1 0 00-1-1h-6a1 1 0 00-1 1v1a2 2 0 002 2z" /></svg>
                        </div>
                        <span class="text-xs font-semibold text-gray-700">King Size Bed</span>
                    </label>

                    <!-- Mini Bar -->
                    <label class="flex items-center gap-3 p-3 border border-gray-200/80 rounded-2xl cursor-pointer hover:border-[#2C7A7B]/40 transition group">
                        <input type="checkbox" name="features[]" value="Mini Bar" {{ in_array('Mini Bar', old('features', $roomFeatures)) ? 'checked' : '' }} class="hidden peer">
                        <div class="w-8 h-8 rounded-xl bg-[#F4EFE6] text-[#2C7A7B] flex items-center justify-center shrink-0 group-hover:scale-105 transition peer-checked:!bg-[#2C7A7B] peer-checked:!text-white">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8m-4-4v4m-5-8l1.5-6h7L17 9m-9 0h10a1 1 0 011 1v2a4 4 0 01-4 4H10a4 4 0 01-4-4v-2a1 1 0 011-1z" /></svg>
                        </div>
                        <span class="text-xs font-semibold text-gray-700">Mini Bar</span>
                    </label>
                </div>
            </div>

            <!-- 3. Room Narrative / Description -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100/50">
                <h3 class="text-base font-serif font-bold text-[#0B2530] mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Room Narrative
                </h3>

                <textarea name="description" rows="5" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-xs text-gray-600 focus:outline-none focus:border-[#2C7A7B] leading-relaxed">{{ old('description', $room->description) }}</textarea>
            </div>

        </div>

        <!-- RIGHT COLUMN (Room Media & Status) -->
        <div class="col-span-12 lg:col-span-4 space-y-6">

            <!-- Room Media -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100/50">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-base font-serif font-bold text-[#0B2530] flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Room Media
                    </h3>
                    <label for="image-upload" class="text-[11px] font-semibold text-[#2C7A7B] cursor-pointer hover:underline flex items-center gap-1">
                        + Add New
                    </label>
                </div>

                @php
                    // Helper URL Gambar Serbaguna
                    $imageUrl = 'https://via.placeholder.com/400x250?text=No+Image';
                    if ($room->image) {
                        if (\Illuminate\Support\Str::startsWith($room->image, ['http://', 'https://'])) {
                            $imageUrl = $room->image;
                        } else {
                            $cleanPath = ltrim($room->image, '/');
                            if (\Illuminate\Support\Str::startsWith($cleanPath, 'storage/')) {
                                $imageUrl = asset($cleanPath);
                            } else {
                                $imageUrl = asset('storage/' . $cleanPath);
                            }
                        }
                    }
                @endphp

                <!-- Primary Photo Display -->
                <div class="relative rounded-xl overflow-hidden mb-3 aspect-[16/10] bg-gray-100">
                    <img id="primary-preview" src="{{ $imageUrl }}" class="w-full h-full object-cover" alt="{{ $room->name }}" />
                    <span class="absolute top-2 left-2 bg-[#2C7A7B] text-white text-[9px] font-bold tracking-wider px-2 py-0.5 rounded">PRIMARY</span>
                </div>

                <!-- Upload Box & Secondary Thumbnails -->
                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div class="bg-gray-100 rounded-xl overflow-hidden aspect-[4/3]">
                        <img id="secondary-preview" src="{{ $imageUrl }}" class="w-full h-full object-cover opacity-80" />
                    </div>

                    <label for="image-upload" class="border-2 border-dashed border-gray-200 rounded-xl flex flex-col items-center justify-center p-2 text-center cursor-pointer hover:bg-gray-50 transition aspect-[4/3]">
                        <svg class="w-5 h-5 text-gray-400 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        <span class="text-[9px] font-bold uppercase tracking-wider text-gray-500">Upload Photo</span>
                        <input id="image-upload" type="file" name="image" class="hidden" accept="image/*" onchange="previewImage(event)">
                    </label>
                </div>

                <!-- Photo Tips -->
                <div class="bg-[#F4EFE6]/60 p-3 rounded-xl border border-amber-900/5">
                    <h4 class="text-[11px] font-bold text-[#0B2530] mb-1">Photo Tips</h4>
                    <p class="text-[10px] text-gray-500 leading-normal">
                        High-resolution, horizontal shots work best. Ensure natural light highlights the organic textures of the room.
                    </p>
                </div>
            </div>

            <!-- Status Switches -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100/50">
                <h3 class="text-base font-serif font-bold text-[#0B2530] mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Status
                </h3>

                <div class="space-y-4 mb-6">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-gray-700">Live on Website</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="is_live" value="1" {{ old('is_live', $room->is_live ?? true) ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#2C7A7B]"></div>
                        </label>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-gray-700">Bookable Online</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="is_bookable" value="1" {{ old('is_bookable', $room->is_bookable ?? true) ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#2C7A7B]"></div>
                        </label>
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-3">
                    <p class="text-[10px] text-gray-400 uppercase tracking-wider mb-0.5">Last modified:</p>
                    <p class="text-xs font-medium text-gray-600 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ $room->updated_at ? $room->updated_at->format('M d, Y - H:i') : '-' }}
                    </p>
                </div>
            </div>

        </div>

    </div>
</form>
<!-- FORM END -->

<script>
    // Live preview gambar saat upload
    function previewImage(event) {
        const input = event.target;
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('primary-preview').src = e.target.result;
                document.getElementById('secondary-preview').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection