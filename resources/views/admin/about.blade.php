@extends('admin.layout')

@section('page_title', 'Edit About Us Content')

@section('content')
@if(session('success'))
<div class="mb-4 p-4 bg-emerald-50 text-emerald-700 rounded-xl text-xs font-medium">
    {{ session('success') }}
</div>
@endif

<form action="{{ route('admin.about.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
    @csrf

    <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm space-y-6">
        <div class="flex items-center gap-2 border-b border-gray-50 pb-4">
            <span class="text-sm font-bold text-[#0B2530] uppercase tracking-wider">Hero Section</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-5">
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">Resort Philosophy / Mission Statement</label>
                    <input type="text" name="mission_statement" value="{{ old('mission_statement', $about->mission_statement) }}" class="w-full border border-gray-200 rounded-xl p-3 text-base text-gray-700 font-serif-luxury bg-gray-50/50 focus:bg-white focus:ring-1 focus:ring-[#0B2530] outline-none transition" placeholder="To provide an unparalleled sanctuary...">
                </div>
            </div>

            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">Hero Background Image</label>
                <div class="relative group rounded-2xl overflow-hidden aspect-[16/10] border border-gray-200 bg-gray-100 flex flex-col items-center justify-center cursor-pointer">
                    @if($about->hero_image)
                        <img src="{{ asset($about->hero_image) }}" class="absolute inset-0 w-full h-full object-cover group-hover:opacity-40 transition duration-300" alt="Hero Preview">
                    @else
                        <div class="absolute inset-0 w-full h-full bg-gray-100 flex items-center justify-center text-gray-400 text-xs italic">No image uploaded</div>
                    @endif
                    
                    <div class="relative z-10 flex flex-col items-center text-center p-4 opacity-0 group-hover:opacity-100 transition duration-300 text-[#0B2530]">
                        <span class="text-xs font-semibold">Click to replace image</span>
                    </div>
                    <input type="file" name="hero_image" class="absolute inset-0 opacity-0 cursor-pointer">
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm space-y-6 mt-6">
        <div class="flex items-center gap-2 border-b border-gray-50 pb-4">
            <span class="text-sm font-bold text-[#0B2530] uppercase tracking-wider">Brand History Section</span>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="md:col-span-3">
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">Our Story Narrative</label>
                <textarea name="story_narrative" rows="6" class="w-full border border-gray-200 rounded-xl p-3 text-sm text-gray-700 bg-gray-50/50 focus:bg-white focus:ring-1 focus:ring-[#0B2530] outline-none transition resize-none" placeholder="Founded on the principles of sustainable luxury...">{{ old('story_narrative', $about->story_narrative) }}</textarea>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm space-y-6 mt-6">
        <div class="flex items-center gap-2 border-b border-gray-50 pb-4">
            <span class="text-sm font-bold text-[#0B2530] uppercase tracking-wider">Gallery Portfolio Preview</span>
        </div>

        <div class="space-y-4">
            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider">Upload Images</label>
            <div class="border border-dashed border-gray-200 rounded-2xl p-6 bg-gray-50/30">
                
                <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-4 mb-4" id="gallery-grid">
                        @if($about->gallery_images)
                            @foreach($about->gallery_images as $index => $image)
                                @if(!empty($image) && file_exists(public_path($image)))
                                    <div class="aspect-square rounded-xl overflow-hidden bg-gray-100 border border-gray-100 relative group shadow-sm">
                                        <img src="{{ asset($image) }}" class="w-full h-full object-cover">
                                        
                                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-200 flex items-center justify-center">
                                            <button 
                                                type="button" 
                                                onclick="if(confirm('Apakah Anda yakin ingin menghapus foto ini?')) { document.getElementById('delete-photo-{{ $index }}').submit(); }"
                                                class="p-2 bg-red-600 hover:bg-red-700 text-white rounded-xl text-xs font-semibold shadow-md transition transform scale-90 group-hover:scale-100 duration-200 flex items-center gap-1"
                                            >
                                                🗑️ Hapus
                                            </button>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        @endif
                    
                    <div id="new-preview-container" class="contents"></div>
                    
                    <label for="gallery-input" class="aspect-square border border-dashed border-gray-300 rounded-xl flex flex-col items-center justify-center cursor-pointer hover:bg-white transition bg-gray-50/50 order-last">
                        <span class="text-2xl text-gray-400 font-light">+</span>
                        <span class="text-[9px] text-gray-400 mt-1" id="file-count">Pilih Foto</span>
                    </label>
                    <input type="file" id="gallery-input" multiple class="hidden" onchange="handleFileSelect(this)">
                    
                    <div id="hidden-inputs-container"></div>
                </div>
                <p class="text-[10px] text-gray-400 font-light">Click the (+) card slot above to select and queue multiple pictures for your resort gallery preview.</p>
            </div>
        </div>
    </div>

    <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
        <a href="#" class="px-6 py-2.5 border border-gray-200 text-gray-500 rounded-xl text-xs font-semibold hover:bg-gray-50 transition">Cancel</a>
        <button type="submit" class="px-6 py-2.5 bg-[#0B2530] text-[#C2A878] rounded-xl text-xs font-semibold hover:bg-opacity-95 shadow-md transition">Save Changes</button>
    </div>
</form>
@if($about->gallery_images)
    @foreach($about->gallery_images as $index => $image)
        <form id="delete-photo-{{ $index }}" action="{{ route('admin.about.delete-image') }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
            <input type="hidden" name="image_path" value="{{ $image }}">
        </form>
    @endforeach
@endif

<script>
    // Array untuk menampung semua berkas foto baru yang dipilih secara bertahap
    let selectedFilesArray = [];

    function handleFileSelect(input) {
        if (!input.files || input.files.length === 0) return;

        // Masukkan file yang baru dipilih ke dalam array utama kita
        Array.from(input.files).forEach(file => {
            selectedFilesArray.push(file);
        });

        // Reset input file bawaan HTML agar bisa memicu event 'onchange' lagi meskipun memilih file yang sama
        input.value = '';

        // Perbarui visual tampilan di layar
        renderPreviews();
    }

    function removeQueuedFile(index) {
        // Menghapus foto dari antrean memori berdasarkan indeksnya jika user membatalkan
        selectedFilesArray.splice(index, 1);
        renderPreviews();
    }

    function renderPreviews() {
        const container = document.getElementById('new-preview-container');
        const hiddenContainer = document.getElementById('hidden-inputs-container');
        const fileCountSpan = document.getElementById('file-count');
        
        // Bersihkan kontainer lama
        container.innerHTML = '';
        hiddenContainer.innerHTML = '';
        
        if (selectedFilesArray.length > 0) {
            fileCountSpan.innerText = selectedFilesArray.length + " file siap simpan";
            fileCountSpan.className = "text-[9px] mt-1 text-emerald-600 font-bold";

            selectedFilesArray.forEach((file, index) => {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    const previewHTML = `
                        <div class="aspect-square rounded-xl overflow-hidden bg-gray-100 border-2 border-emerald-400 relative group shadow-sm">
                            <img src="${e.target.result}" class="w-full h-full object-cover">
                            
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-200 flex items-center justify-center">
                                <button 
                                    type="button" 
                                    onclick="removeQueuedFile(${index})"
                                    class="p-1.5 bg-gray-800 hover:bg-gray-900 text-white rounded-lg text-[10px] font-semibold shadow-md transition"
                                >
                                    ✕ Batal
                                </button>
                            </div>
                            <div class="absolute top-2 left-2 bg-emerald-500 text-white text-[9px] font-bold px-1.5 py-0.5 rounded shadow-sm">
                                Baru
                            </div>
                        </div>
                    `;
                    container.insertAdjacentHTML('beforeend', previewHTML);
                };
                
                reader.readAsDataURL(file);

                // Membuat element transfer data agar terbaca oleh name="gallery_images[]" di backend Laravel
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(file);
                
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'file';
                hiddenInput.name = 'gallery_images[]';
                hiddenInput.files = dataTransfer.files;
                hiddenInput.className = 'hidden';
                hiddenContainer.appendChild(hiddenInput);
            });
        } else {
            fileCountSpan.innerText = "Pilih Foto";
            fileCountSpan.className = "text-[9px] mt-1 text-gray-400 font-light";
        }
    }
</script>
@endsection