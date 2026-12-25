@extends('admin.layout')

@section('page_title', 'Add New Room')

@section('content')

<!-- Alert Error Validation -->
@if ($errors->any())
    <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 text-xs rounded-2xl shadow-sm space-y-1">
        <div class="font-bold flex items-center gap-2">
            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>Gagal menyimpan kamar! Periksa input berikut:</span>
        </div>
        <ul class="list-disc list-inside pl-6 text-[11px] text-red-600">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.rooms.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6 max-w-5xl mx-auto pb-12">
    @csrf

    <!-- Header Navigation & Action Buttons -->
    <div class="flex items-center justify-between mb-2">
        <div>
            <p class="text-[11px] text-gray-400">Rooms / <span class="font-medium text-gray-700">Add New Room</span></p>
            <h1 class="text-3xl font-serif text-[#0B2530] font-normal mt-1">Add New Room</h1>
            <p class="text-xs text-gray-400 font-light mt-0.5">Configure basic details and amenities for a new accommodation unit.</p>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.rooms') }}" class="px-5 py-2.5 border border-gray-200 bg-white text-gray-600 rounded-xl text-xs font-semibold hover:bg-gray-50 transition shadow-sm">Cancel</a>
            <button type="submit" class="px-5 py-2.5 bg-[#0B2530] text-white rounded-xl text-xs font-semibold hover:bg-opacity-90 transition shadow-sm">Save Room</button>
        </div>
    </div>

    <!-- 1. BASIC INFORMATION CARD -->
    <div class="bg-white rounded-3xl p-8 border border-gray-100/80 shadow-sm space-y-6">
        <div class="flex items-center gap-2.5 text-[#2C7A7B]">
            <div class="w-8 h-8 rounded-lg bg-[#F4EFE6] flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h2 class="text-base font-serif font-bold text-[#2C7A7B]">Basic Information</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
            <!-- Room Name -->
            <div>
                <label class="block text-[11px] font-semibold text-gray-500 mb-2">Room Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full border border-gray-100 rounded-xl p-3 text-xs text-gray-700 bg-gray-50/50 focus:bg-white focus:ring-1 focus:ring-[#0B2530] outline-none transition" placeholder="e.g. Sunset Luxury Villa">
            </div>

            <!-- Location Category (Radio Options: Kamar Atas Laut / Kamar Darat) -->
            <div>
                <label class="block text-[11px] font-semibold text-gray-500 mb-2">Location Category</label>
                <div class="flex items-center gap-6 pt-2">
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-medium text-gray-700">
                        <input type="radio" name="category" value="Kamar Atas Laut" {{ old('category', 'Kamar Atas Laut') == 'Kamar Atas Laut' ? 'checked' : '' }} class="text-[#0B2530] focus:ring-0 cursor-pointer">
                        <span>Kamar Atas Laut</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-medium text-gray-700">
                        <input type="radio" name="category" value="Kamar Darat" {{ old('category') == 'Kamar Darat' ? 'checked' : '' }} class="text-[#0B2530] focus:ring-0 cursor-pointer">
                        <span>Kamar Darat</span>
                    </label>
                </div>
            </div>

            <!-- Room Type (Dropdown) -->
            <div>
                <label class="block text-[10px] font-bold tracking-wider text-gray-400 uppercase mb-1">Room Type</label>
                <select name="type" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 text-xs font-medium text-[#0B2530] focus:outline-none focus:border-[#2C7A7B] cursor-pointer">
                    <option value="" disabled {{ old('type', '') == '' ? 'selected' : '' }}>Select Room Type</option>
                    <option value="Basic Room" {{ old('type') == 'Basic Room' ? 'selected' : '' }}>Basic Room</option>
                    <option value="Standard room" {{ old('type') == 'Standard room' ? 'selected' : '' }}>Standard room</option>
                    <option value="Deluxe Room" {{ old('type') == 'Deluxe Room' ? 'selected' : '' }}>Deluxe Room</option>
                    <option value="Suite room" {{ old('type') == 'Suite room' ? 'selected' : '' }}>Suite room</option>
                    <option value="Executive room" {{ old('type') == 'Executive room' ? 'selected' : '' }}>Executive room</option>
                </select>
            </div>

            <!-- Base Price per Night -->
            <div>
                <label class="block text-[11px] font-semibold text-gray-500 mb-2">Base Price per Night (IDR)</label>
                <div class="relative">
                    <span class="absolute left-3.5 top-3 text-xs text-gray-400">Rp</span>
                    <input type="number" step="0.01" name="price" value="{{ old('price') }}" required class="w-full border border-gray-100 rounded-xl p-3 pl-8 text-xs text-gray-700 bg-gray-50/50 focus:bg-white focus:ring-1 focus:ring-[#0B2530] outline-none transition" placeholder="0.00">
                </div>
            </div>

            <!-- Availability Status -->
            <div class="md:col-span-2">
                <label class="block text-[11px] font-semibold text-gray-500 mb-2">Availability Status</label>
                <div class="flex items-center gap-6 pt-2">
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-medium text-gray-700">
                        <input type="radio" name="status" value="Available" {{ old('status', 'Available') == 'Available' ? 'checked' : '' }} class="text-[#0B2530] focus:ring-0 cursor-pointer">
                        <span>Available</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-medium text-gray-700">
                        <input type="radio" name="status" value="Under Maintenance" {{ old('status') == 'Under Maintenance' ? 'checked' : '' }} class="text-[#0B2530] focus:ring-0 cursor-pointer">
                        <span>Under Maintenance</span>
                    </label>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. ROOM NARRATIVE CARD -->
    <div class="bg-white rounded-3xl p-8 border border-gray-100/80 shadow-sm space-y-4">
        <div class="flex items-center gap-2.5 text-[#2C7A7B]">
            <div class="w-8 h-8 rounded-lg bg-[#F4EFE6] flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <h2 class="text-base font-serif font-bold text-[#2C7A7B]">Room Narrative</h2>
        </div>

        <div>
            <label class="block text-[11px] font-semibold text-gray-500 mb-2">Detailed Description</label>
            <textarea name="description" rows="4" class="w-full border border-gray-100 rounded-xl p-3 text-xs text-gray-700 bg-gray-50/50 focus:bg-white focus:ring-1 focus:ring-[#0B2530] outline-none transition resize-none" placeholder="Describe the atmosphere, unique design elements, and view of the room...">{{ old('description') }}</textarea>
        </div>
    </div>

    <!-- 3. AMENITIES & FEATURES CARD -->
    <div class="bg-white rounded-3xl p-8 border border-gray-100/80 shadow-sm space-y-6">
        <div class="flex items-center gap-2.5 text-[#2C7A7B]">
            <div class="w-8 h-8 rounded-lg bg-[#F4EFE6] flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <h2 class="text-base font-serif font-bold text-[#2C7A7B]">Amenities & Features</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
            <label class="flex items-center gap-3 p-3 border border-gray-100 rounded-2xl cursor-pointer hover:border-[#2C7A7B]/30 transition group">
                <input type="checkbox" name="features[]" value="Free WiFi" class="hidden peer" {{ in_array('Free WiFi', old('features', [])) ? 'checked' : '' }}>
                <div class="w-8 h-8 rounded-xl bg-[#F4EFE6] flex items-center justify-center text-[#2C7A7B] shrink-0 group-hover:scale-105 transition peer-checked:bg-[#2C7A7B] peer-checked:text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071a10.5 10.5 0 0114.14 0M1.414 6.586a16.5 16.5 0 0121.172 0" /></svg>
                </div>
                <span class="text-xs font-semibold text-gray-700">Free WiFi</span>
            </label>

            <label class="flex items-center gap-3 p-3 border border-gray-100 rounded-2xl cursor-pointer hover:border-[#2C7A7B]/30 transition group">
                <input type="checkbox" name="features[]" value="Sea View" class="hidden peer" {{ in_array('Sea View', old('features', [])) ? 'checked' : '' }}>
                <div class="w-8 h-8 rounded-xl bg-[#F4EFE6] flex items-center justify-center text-[#2C7A7B] shrink-0 group-hover:scale-105 transition peer-checked:bg-[#2C7A7B] peer-checked:text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2 6c.6 0 1.2.2 1.7.6l1.3 1.1c1 .8 2.4.8 3.4 0l1.2-1.1c1-.8 2.4-.8 3.4 0l1.2 1.1c1 .8 2.4.8 3.4 0l1.3-1.1c.5-.4 1.1-.6 1.7-.6M2 12c.6 0 1.2.2 1.7.6l1.3 1.1c1 .8 2.4.8 3.4 0l1.2-1.1c1-.8 2.4-.8 3.4 0l1.2 1.1c1 .8 2.4.8 3.4 0l1.3-1.1c.5-.4 1.1-.6 1.7-.6" /></svg>
                </div>
                <span class="text-xs font-semibold text-gray-700">Sea View</span>
            </label>

            <label class="flex items-center gap-3 p-3 border border-gray-100 rounded-2xl cursor-pointer hover:border-[#2C7A7B]/30 transition group">
                <input type="checkbox" name="features[]" value="Air Conditioning" class="hidden peer" {{ in_array('Air Conditioning', old('features', [])) ? 'checked' : '' }}>
                <div class="w-8 h-8 rounded-xl bg-[#F4EFE6] flex items-center justify-center text-[#2C7A7B] shrink-0 group-hover:scale-105 transition peer-checked:bg-[#2C7A7B] peer-checked:text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2v20m10-10H2m15.5-5.5L16 8m3.5 8.5L16 16m-8-8L4.5 6.5M8 16l-3.5 3.5" /></svg>
                </div>
                <span class="text-xs font-semibold text-gray-700">Air Conditioning</span>
            </label>

            <label class="flex items-center gap-3 p-3 border border-gray-100 rounded-2xl cursor-pointer hover:border-[#2C7A7B]/30 transition group">
                <input type="checkbox" name="features[]" value="Private Balcony" class="hidden peer" {{ in_array('Private Balcony', old('features', [])) ? 'checked' : '' }}>
                <div class="w-8 h-8 rounded-xl bg-[#F4EFE6] flex items-center justify-center text-[#2C7A7B] shrink-0 group-hover:scale-105 transition peer-checked:bg-[#2C7A7B] peer-checked:text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M3 10h18M5 10v11M9 10v11M13 10v11M17 10v11M4 6h16l-1-3H5L4 6z" /></svg>
                </div>
                <span class="text-xs font-semibold text-gray-700">Private Balcony</span>
            </label>

            <label class="flex items-center gap-3 p-3 border border-gray-100 rounded-2xl cursor-pointer hover:border-[#2C7A7B]/30 transition group">
                <input type="checkbox" name="features[]" value="King Size Bed" class="hidden peer" {{ in_array('King Size Bed', old('features', [])) ? 'checked' : '' }}>
                <div class="w-8 h-8 rounded-xl bg-[#F4EFE6] flex items-center justify-center text-[#2C7A7B] shrink-0 group-hover:scale-105 transition peer-checked:bg-[#2C7A7B] peer-checked:text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7v11m18-11v11M3 14h18M5 11h6a2 2 0 002-2V8a1 1 0 00-1-1H4a1 1 0 00-1 1v1a2 2 0 002 2zm8 0h6a2 2 0 002-2V8a1 1 0 00-1-1h-6a1 1 0 00-1 1v1a2 2 0 002 2z" /></svg>
                </div>
                <span class="text-xs font-semibold text-gray-700">King Size Bed</span>
            </label>

            <label class="flex items-center gap-3 p-3 border border-gray-100 rounded-2xl cursor-pointer hover:border-[#2C7A7B]/30 transition group">
                <input type="checkbox" name="features[]" value="Mini Bar" class="hidden peer" {{ in_array('Mini Bar', old('features', [])) ? 'checked' : '' }}>
                <div class="w-8 h-8 rounded-xl bg-[#F4EFE6] flex items-center justify-center text-[#2C7A7B] shrink-0 group-hover:scale-105 transition peer-checked:bg-[#2C7A7B] peer-checked:text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8m-4-4v4m-5-8l1.5-6h7L17 9m-9 0h10a1 1 0 011 1v2a4 4 0 01-4 4H10a4 4 0 01-4-4v-2a1 1 0 011-1z" /></svg>
                </div>
                <span class="text-xs font-semibold text-gray-700">Mini Bar</span>
            </label>

            <label class="flex items-center gap-3 p-3 border border-gray-100 rounded-2xl cursor-pointer hover:border-[#2C7A7B]/30 transition group">
                <input type="checkbox" name="features[]" value="Smart TV" class="hidden peer" {{ in_array('Smart TV', old('features', [])) ? 'checked' : '' }}>
                <div class="w-8 h-8 rounded-xl bg-[#F4EFE6] flex items-center justify-center text-[#2C7A7B] shrink-0 group-hover:scale-105 transition peer-checked:bg-[#2C7A7B] peer-checked:text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                </div>
                <span class="text-xs font-semibold text-gray-700">Smart TV</span>
            </label>

            <label class="flex items-center gap-3 p-3 border border-gray-100 rounded-2xl cursor-pointer hover:border-[#2C7A7B]/30 transition group">
                <input type="checkbox" name="features[]" value="Coffee Maker" class="hidden peer" {{ in_array('Coffee Maker', old('features', [])) ? 'checked' : '' }}>
                <div class="w-8 h-8 rounded-xl bg-[#F4EFE6] flex items-center justify-center text-[#2C7A7B] shrink-0 group-hover:scale-105 transition peer-checked:bg-[#2C7A7B] peer-checked:text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18 8h1a4 4 0 010 8h-1M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8zM6 1v3M10 1v3M14 1v3" /></svg>
                </div>
                <span class="text-xs font-semibold text-gray-700">Coffee Maker</span>
            </label>
        </div>
    </div>

    <!-- 4. ROOM MEDIA CARD -->
    <div class="bg-white rounded-3xl p-8 border border-gray-100/80 shadow-sm space-y-6">
        <div class="flex items-center gap-2.5 text-[#2C7A7B]">
            <div class="w-8 h-8 rounded-lg bg-[#F4EFE6] flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <h2 class="text-base font-serif font-bold text-[#2C7A7B]">Room Media</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="md:col-span-1">
                <label class="block text-[11px] font-semibold text-gray-500 mb-2">Main Image (Thumbnail)</label>
                <div class="aspect-[4/3] border-2 border-dashed border-gray-300 rounded-2xl bg-gray-100 flex flex-col items-center justify-center cursor-pointer hover:bg-gray-200/50 transition relative overflow-hidden group">
                    <img id="main-thumbnail-preview" class="hidden absolute inset-0 w-full h-full object-cover">
                    <div class="w-8 h-8 rounded-xl bg-[#F4EFE6] flex items-center justify-center text-[#2C7A7B] mb-1 group-hover:scale-105 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <span class="text-[10px] text-gray-500 font-semibold uppercase mt-1">Change Image</span>
                    <span class="text-[8px] text-gray-400">UPLOAD THUMBNAIL</span>
                    <input type="file" name="image" required class="absolute inset-0 opacity-0 cursor-pointer" onchange="previewMainThumbnail(this)">
                </div>
            </div>

            <div class="md:col-span-3">
                <label class="block text-[11px] font-semibold text-gray-500 mb-2">Gallery Photos</label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div id="gallery-previews" class="contents"></div>
                    <label class="aspect-[4/3] border border-dashed border-gray-300 rounded-2xl flex flex-col items-center justify-center cursor-pointer hover:bg-gray-50 transition bg-gray-50/50 group">
                        <div class="w-7 h-7 rounded-lg bg-[#F4EFE6] flex items-center justify-center text-[#2C7A7B] group-hover:scale-105 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                        </div>
                        <input type="file" id="room-gallery-input" multiple class="hidden" onchange="handleRoomGallerySelect(this)">
                    </label>
                    <div id="room-hidden-gallery-inputs"></div>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
function previewMainThumbnail(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.getElementById('main-thumbnail-preview');
            img.src = e.target.result;
            img.classList.remove('hidden');
        }
        reader.readAsDataURL(input.files[0]);
    }
}

let roomGalleryFiles = [];

function handleRoomGallerySelect(input) {
    if (!input.files || input.files.length === 0) return;

    Array.from(input.files).forEach(file => {
        roomGalleryFiles.push(file);
    });

    input.value = '';
    renderRoomGallery();
}

function removeRoomGalleryFile(index) {
    roomGalleryFiles.splice(index, 1);
    renderRoomGallery();
}

function renderRoomGallery() {
    const container = document.getElementById('gallery-previews');
    const hiddenContainer = document.getElementById('room-hidden-gallery-inputs');
    
    container.innerHTML = '';
    hiddenContainer.innerHTML = '';

    roomGalleryFiles.forEach((file, index) => {
        const reader = new FileReader();
        reader.onload = function(e) {
            const previewHTML = `
                <div class="aspect-[4/3] rounded-2xl overflow-hidden bg-gray-100 border border-gray-200 relative group shadow-sm">
                    <img src="${e.target.result}" class="w-full h-full object-cover">
                    <button type="button" onclick="removeRoomGalleryFile(${index})" class="absolute top-2 right-2 bg-red-600 text-white w-5 h-5 rounded-full flex items-center justify-center text-[10px] font-bold shadow hover:bg-red-700 transition">✕</button>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', previewHTML);
        };
        reader.readAsDataURL(file);

        const dt = new DataTransfer();
        dt.items.add(file);
        const hiddenInput = document.createElement('input');
        hiddenInput.type = 'file';
        hiddenInput.name = 'gallery[]';
        hiddenInput.files = dt.files;
        hiddenInput.className = 'hidden';
        hiddenContainer.appendChild(hiddenInput);
    });
}
</script>
@endsection