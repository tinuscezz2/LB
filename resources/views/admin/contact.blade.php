@extends('admin.layout')

@section('page_title', 'Contact Information')

@section('content')
@if (session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium px-4 py-3 rounded-xl">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-6 bg-red-50 border border-red-200 text-red-600 text-xs px-4 py-3 rounded-xl">
        <ul class="list-disc pl-4 space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.contact.update') }}" method="POST" class="space-y-6">
    @csrf
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <div>
            <h3 class="text-2xl font-medium text-[#0B2530] font-serif-luxury tracking-wide">Global Contact Details</h3>
            <p class="text-xs text-gray-400 font-light mt-1">Data ini tampil di halaman Contact dan dipakai semua tombol WhatsApp di website.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('contact') }}" target="_blank" class="text-xs text-gray-500 hover:text-[#0B2530] underline">Lihat halaman Contact ↗</a>
            <button type="submit" class="inline-flex items-center gap-2 bg-[#0B2530] text-[#C2A878] px-5 py-2.5 rounded-xl text-xs font-semibold hover:bg-opacity-90 transition shadow-md">
                💾 Save Changes
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">

        <!-- KOLOM KIRI: FORM -->
        <div class="lg:col-span-2 space-y-6">

            <!-- WhatsApp -->
            <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm space-y-6">
                <div class="flex items-center gap-2 border-b border-gray-50 pb-4">
                    <span class="text-lg">💬</span>
                    <h4 class="text-xs font-bold text-[#0B2530] uppercase tracking-wider">WhatsApp Management</h4>
                </div>

                @foreach ([
                    'whatsapp_1' => 'Primary Number (Reservations) *',
                    'whatsapp_2' => 'Secondary Number (Guest Services)',
                    'whatsapp_3' => 'Third Number (Optional)',
                ] as $field => $label)
                    <div class="space-y-2">
                        <label for="{{ $field }}" class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider">{{ $label }}</label>
                        <div class="border-b border-gray-200 pb-2">
                            <input type="text" id="{{ $field }}" name="{{ $field }}"
                                   value="{{ old($field, $contact->$field) }}"
                                   placeholder="+62 812 3456 7890"
                                   @if ($field === 'whatsapp_1') required @endif
                                   data-preview="{{ $field }}"
                                   class="w-full bg-transparent border-none text-sm font-medium text-gray-700 outline-none p-0 focus:ring-0">
                        </div>
                    </div>
                @endforeach
                <p class="text-[10px] text-gray-400 italic font-light">Nomor utama dipakai untuk semua tombol "Chat via WhatsApp". Format 08xx otomatis diubah ke 628xx.</p>
            </div>

            <!-- Alamat -->
            <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm space-y-4">
                <div class="flex items-center gap-2 border-b border-gray-50 pb-3">
                    <span class="text-base">🏝️</span>
                    <h4 class="text-xs font-bold text-[#0B2530] uppercase tracking-wider">Alamat Resort *</h4>
                </div>
                <textarea name="location_address" rows="3" required
                          class="w-full bg-gray-50 border border-gray-100 rounded-xl p-3 text-xs text-gray-700 focus:outline-none focus:border-[#C2A878]">{{ old('location_address', $contact->location_address) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Email -->
                <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm space-y-4">
                    <div class="flex items-center gap-2 border-b border-gray-50 pb-3">
                        <span class="text-base">✉️</span>
                        <h4 class="text-xs font-bold text-[#0B2530] uppercase tracking-wider">Official Email *</h4>
                    </div>
                    <input type="email" name="email_address" required
                           value="{{ old('email_address', $contact->email_address) }}"
                           data-preview="email_address"
                           placeholder="hello@lounusa.com"
                           class="w-full bg-transparent border-b border-gray-200 pb-1.5 text-xs font-medium text-gray-700 outline-none focus:ring-0 p-0">
                </div>

                <!-- Google Maps -->
                <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm space-y-4">
                    <div class="flex items-center gap-2 border-b border-gray-50 pb-3">
                        <span class="text-base">📍</span>
                        <h4 class="text-xs font-bold text-[#0B2530] uppercase tracking-wider">Google Maps</h4>
                    </div>
                    <textarea name="map_iframe_url" rows="3"
                              placeholder="Tempel kode <iframe> atau link https://www.google.com/maps/embed?..."
                              class="w-full bg-gray-50 border border-gray-100 rounded-xl p-2 text-[11px] text-gray-700 focus:outline-none focus:border-[#C2A878]">{{ old('map_iframe_url', $contact->map_iframe_url) }}</textarea>
                    <p class="text-[10px] text-gray-400 italic font-light">Google Maps → Bagikan → Sematkan peta → salin HTML. Kosongkan untuk memakai peta bawaan.</p>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN: LIVE PREVIEW -->
        <div class="space-y-4">
            <span class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest pl-1">👁️ Live Preview (Mobile Card)</span>

            <div class="bg-[#F6F2E9] rounded-[2.5rem] border-[6px] border-white shadow-xl overflow-hidden max-w-[340px] mx-auto">
                <div class="relative h-44 bg-cover bg-center flex items-end p-5 text-white" style="background-image: url('{{ asset('images/gallery/plang.jpg') }}');">
                    <div class="absolute inset-0 bg-black/20"></div>
                    <div class="relative z-10">
                        <h4 class="text-xl font-serif-luxury tracking-wide font-medium leading-tight">Get in Touch</h4>
                        <p class="text-[10px] text-white/90 font-light mt-0.5">We're here for you.</p>
                    </div>
                </div>

                <div class="p-6 space-y-5 bg-[#FDFBF7]">
                    <div class="space-y-1.5">
                        <span class="block text-[8px] font-bold text-gray-400 uppercase tracking-wider">Reservations</span>
                        <div class="flex items-center gap-3 bg-white p-2.5 rounded-xl border border-gray-100/80 shadow-sm">
                            <span class="w-7 h-7 bg-emerald-50 rounded-lg flex items-center justify-center text-xs text-emerald-600">💬</span>
                            <span id="preview-whatsapp_1" class="text-xs font-semibold text-gray-700">{{ old('whatsapp_1', $contact->whatsapp_1) ?: '-' }}</span>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <span class="block text-[8px] font-bold text-gray-400 uppercase tracking-wider">Email Us</span>
                        <div class="flex items-center gap-3 bg-white p-2.5 rounded-xl border border-gray-100/80 shadow-sm">
                            <span class="w-7 h-7 bg-sky-50 rounded-lg flex items-center justify-center text-xs text-sky-600">✉️</span>
                            <span id="preview-email_address" class="text-xs font-semibold text-gray-700 truncate max-w-[180px]">{{ old('email_address', $contact->email_address) ?: '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <p class="text-center text-[10px] text-gray-400 font-light italic mt-2">Preview berubah saat Anda mengetik.</p>
        </div>
    </div>
</form>

<script>
    document.querySelectorAll('[data-preview]').forEach(function (input) {
        input.addEventListener('input', function () {
            var target = document.getElementById('preview-' + input.dataset.preview);
            if (target) target.textContent = input.value || '-';
        });
    });
</script>
@endsection
