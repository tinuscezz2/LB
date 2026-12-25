@extends('admin.layout')

@section('page_title', 'Edit Website Content')

@section('content')
<!-- Notifikasi Sukses -->
@if(session('success'))
<div class="mb-4 p-4 bg-emerald-50 text-emerald-700 rounded-xl text-xs font-medium">
    {{ session('success') }}
</div>
@endif

<form action="{{ route('admin.content.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
    @csrf
    
    <!-- HERO SECTION -->
    <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm space-y-6">
        <div class="flex items-center gap-2 border-b border-gray-50 pb-4">
            <span class="text-sm font-bold text-[#0B2530] uppercase tracking-wider">Hero Section</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-5">
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">Hero Title</label>
                    <input type="text" name="hero_title" class="w-full border border-gray-200 rounded-xl p-3 text-base text-gray-700 font-serif-luxury bg-gray-50/50 focus:bg-white focus:ring-1 focus:ring-[#0B2530] outline-none transition" value="{{ old('hero_title', $content?->hero_title) }}">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">Hero Subtitle</label>
                    <textarea name="hero_subtitle" rows="3" class="w-full border border-gray-200 rounded-xl p-3 text-sm text-gray-600 font-light bg-gray-50/50 focus:bg-white focus:ring-1 focus:ring-[#0B2530] outline-none transition resize-none">{{ old('hero_subtitle', $content?->hero_subtitle) }}</textarea>
                </div>
            </div>

            <!-- Preview & Upload Gambar Hero -->
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">Hero Background Image</label>
                <div class="relative group rounded-2xl overflow-hidden aspect-[16/10] border border-gray-200 bg-gray-100 flex flex-col items-center justify-center cursor-pointer">
                    <!-- Menampilkan gambar yang aktif di DB atau gambar default -->
                    <img id="hero-preview" src="{{ asset($content?->hero_image ?? 'images/gallery/plang.jpg') }}" class="absolute inset-0 w-full h-full object-cover group-hover:opacity-40 transition duration-300" alt="Hero Preview">
                    
                    <div class="relative z-10 flex flex-col items-center text-center p-4 opacity-0 group-hover:opacity-100 transition duration-300 text-[#0B2530]">
                        <span class="text-xs font-semibold">Click to replace image</span>
                    </div>
                    
                    <!-- Auto-submit dihapus, diganti dengan live preview -->
                    <input type="file" name="hero_image" class="absolute inset-0 opacity-0 cursor-pointer" onchange="previewHeroImage(event)">
                </div>
            </div>
        </div>
    </div>

    <!-- OUR STORY SECTION -->
    <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm space-y-6 mt-6">
        <div class="flex items-center gap-2 border-b border-gray-50 pb-4">
            <span class="text-sm font-bold text-[#0B2530] uppercase tracking-wider">Our Story Section</span>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="md:col-span-2">
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">Brand Narrative</label>
                <textarea name="brand_narrative" rows="6" class="w-full border border-gray-200 rounded-xl p-3 text-sm text-gray-700 bg-gray-50/50 focus:bg-white focus:ring-1 focus:ring-[#0B2530] outline-none transition resize-none">{{ old('brand_narrative', $content?->brand_narrative) }}</textarea>
            </div>
            
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">Story Showcase Image</label>
                <div class="border border-dashed border-gray-200 rounded-xl p-4 text-center bg-gray-50/30">
                    @if($content?->story_image)
                        <img src="{{ asset($content->story_image) }}" class="w-full h-24 object-cover rounded-lg mb-3 shadow-sm">
                    @endif
                    <input type="file" name="story_image" class="text-xs w-full text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200 transition">
                </div>
            </div>
        </div>
    </div>

    <!-- ACCOMMODATIONS SECTION -->
    <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm space-y-6 mt-6">
        <div class="flex items-center gap-2 border-b border-gray-50 pb-4">
            <span class="text-sm font-bold text-[#0B2530] uppercase tracking-wider">Accommodations Section</span>
        </div>
        <div>
            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">Accommodation Main Title</label>
            <input type="text" name="accommodation_title" class="w-full border border-gray-200 rounded-xl p-3 text-base text-gray-700 font-serif-luxury bg-gray-50/50 focus:bg-white focus:ring-1 focus:ring-[#0B2530] outline-none transition" value="{{ old('accommodation_title', $content?->accommodation_title) }}">
        </div>
    </div>

    <!-- ROOMS DISPLAY LIST -->
    <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm space-y-6 mt-6">
        <div class="flex items-center gap-2 border-b border-gray-50 pb-4">
            <span class="text-sm font-bold text-[#0B2530] uppercase tracking-wider">Rooms Display List</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <!-- Room Slot 1 -->
            <div class="p-4 border border-gray-100 rounded-2xl bg-gray-50/50 space-y-4">
                <span class="text-[10px] font-bold text-amber-600 uppercase">Room Slot 1</span>
                <div>
                    <label class="block text-[9px] font-bold text-gray-400 uppercase mb-1">Room Name</label>
                    <input type="text" name="room1_name" value="{{ old('room1_name', $content?->room1_name) }}" class="w-full border border-gray-200 rounded-lg p-2 text-xs outline-none bg-white">
                </div>
                <div>
                    <label class="block text-[9px] font-bold text-gray-400 uppercase mb-1">Room Type</label>
                    <input type="text" name="room1_type" value="{{ old('room1_type', $content?->room1_type) }}" class="w-full border border-gray-200 rounded-lg p-2 text-xs outline-none bg-white" placeholder="e.g. Deluxe Room">
                </div>
                <div>
                    <label class="block text-[9px] font-bold text-gray-400 uppercase mb-1">Price per Night</label>
                    <input type="text" name="room1_price" value="{{ old('room1_price', $content?->room1_price) }}" class="w-full border border-gray-200 rounded-lg p-2 text-xs outline-none bg-white" placeholder="e.g. Rp 330.000">
                </div>
                <div>
                    <label class="block text-[9px] font-bold text-gray-400 uppercase mb-1">Features (Separate with commas)</label>
                    <input type="text" name="room1_features" value="{{ old('room1_features', $content?->room1_features) }}" class="w-full border border-gray-200 rounded-lg p-2 text-xs outline-none bg-white" placeholder="King Bed, Free Wi-Fi">
                </div>
                <div>
                    <label class="block text-[9px] font-bold text-gray-400 uppercase mb-1">Room Image</label>
                    <input type="file" name="room1_image" class="text-xs w-full">
                </div>
            </div>

            <!-- Room Slot 2 -->
            <div class="p-4 border border-gray-100 rounded-2xl bg-gray-50/50 space-y-4">
                <span class="text-[10px] font-bold text-amber-600 uppercase">Room Slot 2</span>
                <div>
                    <label class="block text-[9px] font-bold text-gray-400 uppercase mb-1">Room Name</label>
                    <input type="text" name="room2_name" value="{{ old('room2_name', $content?->room2_name) }}" class="w-full border border-gray-200 rounded-lg p-2 text-xs outline-none bg-white">
                </div>
                <div>
                    <label class="block text-[9px] font-bold text-gray-400 uppercase mb-1">Room Type</label>
                    <input type="text" name="room2_type" value="{{ old('room2_type', $content?->room2_type) }}" class="w-full border border-gray-200 rounded-lg p-2 text-xs outline-none bg-white">
                </div>
                <div>
                    <label class="block text-[9px] font-bold text-gray-400 uppercase mb-1">Price per Night</label>
                    <input type="text" name="room2_price" value="{{ old('room2_price', $content?->room2_price) }}" class="w-full border border-gray-200 rounded-lg p-2 text-xs outline-none bg-white">
                </div>
                <div>
                    <label class="block text-[9px] font-bold text-gray-400 uppercase mb-1">Features</label>
                    <input type="text" name="room2_features" value="{{ old('room2_features', $content?->room2_features) }}" class="w-full border border-gray-200 rounded-lg p-2 text-xs outline-none bg-white">
                </div>
                <div>
                    <label class="block text-[9px] font-bold text-gray-400 uppercase mb-1">Room Image</label>
                    <input type="file" name="room2_image" class="text-xs w-full">
                </div>
            </div>

            <!-- Room Slot 3 -->
            <div class="p-4 border border-gray-100 rounded-2xl bg-gray-50/50 space-y-4">
                <span class="text-[10px] font-bold text-amber-600 uppercase">Room Slot 3</span>
                <div>
                    <label class="block text-[9px] font-bold text-gray-400 uppercase mb-1">Room Name</label>
                    <input type="text" name="room3_name" value="{{ old('room3_name', $content?->room3_name) }}" class="w-full border border-gray-200 rounded-lg p-2 text-xs outline-none bg-white">
                </div>
                <div>
                    <label class="block text-[9px] font-bold text-gray-400 uppercase mb-1">Room Type</label>
                    <input type="text" name="room3_type" value="{{ old('room3_type', $content?->room3_type) }}" class="w-full border border-gray-200 rounded-lg p-2 text-xs outline-none bg-white">
                </div>
                <div>
                    <label class="block text-[9px] font-bold text-gray-400 uppercase mb-1">Price per Night</label>
                    <input type="text" name="room3_price" value="{{ old('room3_price', $content?->room3_price) }}" class="w-full border border-gray-200 rounded-lg p-2 text-xs outline-none bg-white">
                </div>
                <div>
                    <label class="block text-[9px] font-bold text-gray-400 uppercase mb-1">Features</label>
                    <input type="text" name="room3_features" value="{{ old('room3_features', $content?->room3_features) }}" class="w-full border border-gray-200 rounded-lg p-2 text-xs outline-none bg-white">
                </div>
                <div>
                    <label class="block text-[9px] font-bold text-gray-400 uppercase mb-1">Room Image</label>
                    <input type="file" name="room3_image" class="text-xs w-full">
                </div>
            </div>

        </div>
    </div>

    <!-- ACTION BUTTONS -->
    <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
        <button type="submit" class="px-6 py-2.5 bg-[#0B2530] text-[#C2A878] rounded-xl text-xs font-semibold hover:bg-opacity-95 shadow-md transition">Save Changes</button>
    </div>
</form>

<script>
    function previewHeroImage(event) {
        const reader = new FileReader();
        reader.onload = function(){
            const output = document.getElementById('hero-preview');
            if (output) {
                output.src = reader.result;
            }
        };
        if (event.target.files && event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
        }
    }
</script>
@endsection