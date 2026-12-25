<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Lounusa Beach Resort</title>

  <script src="https://cdn.tailwindcss.com"></script>

  <link rel="stylesheet" href="<?php echo asset('css/app.css'); ?>">
  <script src="<?php echo asset('js/main.js'); ?>" defer></script>

  <style>
    html {
      scroll-behavior: smooth;
    }
    /* Font Playfair Display atau Serif mewah untuk Heading sesuai desain */
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..700;1,400..700&display=swap');
    .font-serif-luxury {
      font-family: 'Playfair Display', Georgia, serif;
    }
  </style>
</head>

<body class="bg-[#F9F6F0] font-sans text-gray-800">
  <?php
  // Pastikan session sudah dimulai di bagian paling atas file index/header Anda
  if (session_status() === PHP_SESSION_NONE) {
      session_start();
  }
  ?>

  <header class="absolute w-full z-50 bg-transparent">
      <div class="max-w-7xl mx-auto flex justify-between items-center px-8 py-6 relative">
        <h1 class="text-white text-xl font-medium tracking-widest font-serif-luxury">
          <a href="/">Lounusa Beach Resort</a>
        </h1>
        
        <nav class="hidden md:flex gap-8 text-sm text-white/90 font-light tracking-wide items-center">
          <a href="/profil" class="hover:text-[#C2A878] transition">About</a>
          <a href="/kamar-laut" class="hover:text-[#C2A878] transition">Rooms</a>
          <a href="/fasilitas" class="hover:text-[#C2A878] transition">Facilities</a>
          <a href="/contact" class="hover:text-[#C2A878] transition">Contact</a>
        </nav>
        
        <div class="flex items-center gap-2">
          @guest
            <a href="{{ route('login') }}" class="bg-[#0B2530] text-white px-6 py-2.5 rounded-full text-xs font-medium tracking-wider uppercase hover:bg-opacity-90 transition shadow-sm ml-4">
              Login
            </a>
          @else
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 text-xs font-light tracking-widest text-[#ffffff] uppercase hover:text-[#C2A878] transition ml-4">
              <span>Admin</span>
            </a>
            <form method="POST" action="{{ route('logout') }}" class="inline">
              @csrf
              <button type="submit" class="flex items-center gap-2 text-xs font-light tracking-widest text-[#ffffff] uppercase hover:text-red-600 transition ml-4 bg-transparent border-0 cursor-pointer">
              <span>Logout</span>
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l3 3m0 0l-3 3m3-3H8.25" />
              </svg>
              </button>
            </form>
          @endguest

          <button id="menu-toggle-btn" type="button" class="inline-flex md:hidden items-center justify-center p-2 rounded-md text-white hover:bg-white/10 focus:outline-none transition ml-2">
            <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>
        </div>

        <div id="mobile-dropdown-menu" class="hidden absolute top-full left-0 w-full bg-[#0B2530]/95 backdrop-blur-md border-b border-gray-800 shadow-xl py-4 px-8 flex flex-col space-y-4 text-xs tracking-widest uppercase text-white/90 font-light md:hidden transition-all duration-300">
          <a href="/profil" class="hover:text-[#C2A878] py-1 border-b border-gray-800/50">About</a>
          <a href="/kamar-laut" class="hover:text-[#C2A878] py-1 border-b border-gray-800/50">Rooms</a>
          <a href="/fasilitas" class="hover:text-[#C2A878] py-1 border-b border-gray-800/50">Facilities</a>
          <a href="/contact" class="hover:text-[#C2A878] py-1">Contact</a>
        </div>
      </div>
    </header>

    <script>
      document.addEventListener('DOMContentLoaded', function () {
        const btn = document.getElementById('menu-toggle-btn');
        const menu = document.getElementById('mobile-dropdown-menu');

        if (btn && menu) {
          btn.addEventListener('click', function () {
            menu.classList.toggle('hidden');
          });
        }
      });
    </script>
  </header>

  <!-- UBAH BAGIAN HERO BANNER UTAMA MENJADI SEPERTI INI -->
  <section class="relative h-[110vh] bg-cover bg-center flex items-center justify-center text-white" style="background-image: url('{{ asset($content?->hero_image ?? 'images/default-hero.jpg') }}');">
      <div class="absolute inset-0 bg-black/30"></div>
      
      <div class="relative z-10 text-center px-6 max-w-4xl mx-auto mt-20">
          <!-- Mengambil Title secara dinamis dengan Fallback -->
          <h2 class="text-5xl md:text-7xl font-serif-luxury tracking-wide mb-4">
              {{ $content?->hero_title ?? 'Welcome to Lounusa Beach Resort' }}
          </h2>

          <!-- Mengambil Subtitle secara dinamis dengan Fallback -->
          <p class="italic font-serif-luxury text-xl md:text-2xl text-white/90 mb-10 tracking-wide">
              {{ $content?->hero_subtitle ?? 'Experience Modern Luxury & Unmatched Ocean Views' }}
          </p>
        
          <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
              <a href="#rooms" class="w-full sm:w-auto px-8 py-3 bg-[#12222E] text-white text-sm tracking-wider font-medium rounded-full hover:bg-opacity-90 transition shadow-lg">Explore Rooms</a>
              <a href="https://wa.me/{{ $waNumber }}" target="_blank" class="w-full sm:w-auto px-8 py-3 bg-white/90 backdrop-blur text-gray-800 text-sm tracking-wider font-medium rounded-full hover:bg-white transition shadow-lg">Chat via WhatsApp</a>
          </div>
      </div>
  </section>

  <!-- UBAH BAGIAN DESCRIPTION PADA SECTION ABOUT/OUR STORY -->
  <section id="about" class="py-20 bg-[#F4EFE6]">
      <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-12 items-center px-6">
          
          <div class="rounded-3xl overflow-hidden shadow-sm aspect-[4/3] bg-gray-100">
              <img src="{{ asset($content?->story_image ?? 'images/gallery/resort_view.jpg') }}" class="w-full h-full object-cover" alt="Lounusa Resort Story Image">
          </div>

          <div class="space-y-4">
              <span class="text-xs uppercase tracking-widest text-gray-400 font-semibold block">Our Story</span>
              <h3 class="text-3xl font-serif-luxury text-[#1C2D37]">A Sanctuary of Natural Elegance</h3>
              
              <p class="text-sm text-gray-500 leading-relaxed font-light">
                  {{ $content?->brand_narrative ?? 'Welcome to Lounusa Resort, where luxury meets nature in perfect harmony.' }}
              </p>
              
              <a href="#" class="inline-block text-xs font-semibold tracking-wider text-gray-700 hover:text-black border-b border-gray-400 pb-1 pt-2">Discover Our Heritage →</a>
          </div>
      </div>
  </section>
  
  <section id="rooms" class="py-24 px-8 bg-white">
    <div class="max-w-7xl mx-auto space-y-16">
      
      <div class="text-center space-y-2">
        <span class="text-xs uppercase tracking-widest text-gray-400 font-semibold block">Accommodations</span>
        <h2 class="text-4xl md:text-5xl font-serif-luxury text-[#1C2D37] tracking-wide">
          {{ $content->accommodation_title ?? 'Luxury Refined for Rest' }}
        </h2>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-8 dynamic-rooms-container">
          
          <div class="bg-[#FDFBF7] border border-gray-100 rounded-[32px] overflow-hidden shadow-sm flex flex-col justify-between h-full">
              <div>
                  <div class="relative aspect-[4/3] w-full bg-gray-100">
                      <img src="{{ asset($content->room1_image ?? 'images/rooms/deluxe.jpg') }}" class="w-full h-full object-cover" alt="Room 1">
                      <span class="absolute top-4 left-4 px-4 py-1.5 bg-white/95 backdrop-blur text-[10px] font-bold tracking-wider uppercase text-gray-700 rounded-full shadow-sm">
                          {{ $content->room1_price ?? 'RP 330.000 - RP 440.000 / NIGHT' }}
                      </span>
                  </div>
                  <div class="p-8 space-y-4">
                      <div>
                          <span class="text-[10px] uppercase tracking-widest text-amber-600 font-bold block">{{ $content->room1_type ?? 'DELUXE ROOM' }}</span>
                          <h4 class="text-2xl font-serif-luxury text-[#1C2D37] mt-1">{{ $content->room1_name ?? 'Deluxe Room' }}</h4>
                      </div>
                      
                      <div class="space-y-2 border-t border-gray-100 pt-5">
                          @if($content?->room1_features)
                              @foreach(explode(',', $content->room1_features) as $feature)
                                  <span class="block text-sm text-gray-500 font-light">• {{ trim($feature) }}</span>
                              @endforeach
                          @else
                              <span class="block text-sm text-gray-400 font-light italic">No features specified</span>
                          @endif
                      </div>
                  </div>
              </div>
              <div class="p-8 pt-0">
                  <a href="#" class="block w-full text-center py-3.5 border border-gray-200 hover:border-[#1C2D37] hover:bg-[#1C2D37] hover:text-white text-gray-700 rounded-xl text-xs font-semibold transition tracking-wider uppercase">
                      View Details
                  </a>
              </div>
          </div>

          <div class="bg-[#FDFBF7] border border-gray-100 rounded-[32px] overflow-hidden shadow-sm flex flex-col justify-between h-full">
              <div>
                  <div class="relative aspect-[4/3] w-full bg-gray-100">
                      <img src="{{ asset($content->room2_image ?? 'images/rooms/suite.jpg') }}" class="w-full h-full object-cover" alt="Room 2">
                      <span class="absolute top-4 left-4 px-4 py-1.5 bg-white/95 backdrop-blur text-[10px] font-bold tracking-wider uppercase text-gray-700 rounded-full shadow-sm">
                          {{ $content->room2_price ?? 'RP 550.000 / NIGHT' }}
                      </span>
                  </div>
                  <div class="p-8 space-y-4">
                      <div>
                          <span class="text-[10px] uppercase tracking-widest text-amber-600 font-bold block">{{ $content->room2_type ?? 'SUITE ROOM' }}</span>
                          <h4 class="text-2xl font-serif-luxury text-[#1C2D37] mt-1">{{ $content->room2_name ?? 'Suite Room' }}</h4>
                      </div>
                      
                      <div class="space-y-2 border-t border-gray-100 pt-5">
                          {{-- Menambahkan ? sebelum -> untuk menangani null --}}
                          @if($content?->room2_features)
                              @foreach(explode(',', $content->room2_features) as $feature)
                                  <span class="block text-sm text-gray-500 font-light">• {{ trim($feature) }}</span>
                              @endforeach
                          @else
                              <span class="block text-sm text-gray-400 font-light italic">No features specified</span>
                          @endif
                      </div>
                  </div>
              </div>
              <div class="p-8 pt-0">
                  <a href="#" class="block w-full text-center py-3.5 border border-gray-200 hover:border-[#1C2D37] hover:bg-[#1C2D37] hover:text-white text-gray-700 rounded-xl text-xs font-semibold transition tracking-wider uppercase">
                      View Details
                  </a>
              </div>
          </div>

          <div class="bg-[#FDFBF7] border border-gray-100 rounded-[32px] overflow-hidden shadow-sm flex flex-col justify-between h-full">
              <div>
                  <div class="relative aspect-[4/3] w-full bg-gray-100">
                      <img src="{{ asset($content->room3_image ?? 'images/rooms/executive.jpg') }}" class="w-full h-full object-cover" alt="Room 3">
                      <span class="absolute top-4 left-4 px-4 py-1.5 bg-white/95 backdrop-blur text-[10px] font-bold tracking-wider uppercase text-gray-700 rounded-full shadow-sm">
                          {{ $content->room3_price ?? 'RP 660.000 / NIGHT' }}
                      </span>
                  </div>
                  <div class="p-8 space-y-4">
                      <div>
                          <span class="text-[10px] uppercase tracking-widest text-amber-600 font-bold block">{{ $content->room3_type ?? 'EXECUTIVE ROOM' }}</span>
                          <h4 class="text-2xl font-serif-luxury text-[#1C2D37] mt-1">{{ $content->room3_name ?? 'Executive Room' }}</h4>
                      </div>
                      
                      <div class="space-y-2 border-t border-gray-100 pt-5">
                          {{-- Menambahkan ? sebelum -> untuk menangani null --}}
                          @if($content?->room3_features)
                              @foreach(explode(',', $content->room3_features) as $feature)
                                  <span class="block text-sm text-gray-500 font-light">• {{ trim($feature) }}</span>
                              @endforeach
                          @else
                              <span class="block text-sm text-gray-400 font-light italic">No features specified</span>
                          @endif
                      </div>
                  </div>
              </div>
              <div class="p-8 pt-0">
                  <a href="#" class="block w-full text-center py-3.5 border border-gray-200 hover:border-[#1C2D37] hover:bg-[#1C2D37] hover:text-white text-gray-700 rounded-xl text-xs font-semibold transition tracking-wider uppercase">
                      View Details
                  </a>
              </div>
          </div>

      </div>
    </div>
  </section>

  <section id="location" class="py-24 bg-[#0D1B23] text-white px-8 relative overflow-hidden">
    <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-16 items-center relative z-10">
      
      <div class="space-y-8">
        <div class="space-y-2">
          <span class="text-xs uppercase tracking-widest text-[#00AEC7] font-semibold block">Our Location</span>
          <h3 class="text-3xl md:text-5xl font-serif-luxury text-white">Escape to Amahai</h3>
        </div>
        
        <div class="space-y-6 text-sm text-white/80 font-light">
          <div class="flex gap-4 items-start">
            <span class="text-lg"></span>
            <p class="leading-relaxed">
              Jl. Chr. M. Tiahahu, Amahai, Kec. Amahai,<br>
              Kabupaten Maluku Tengah, Maluku,<br>
              Indonesia
            </p>
          </div>
          <div class="flex gap-4 items-start">
            <span class="text-lg"></span>
            <p class="leading-relaxed">
              Easily accessible from the city center, surrounded by beautiful mountain scenery and fresh air.
            </p>
          </div>
        </div>

        <div class="pt-4">
          <a href="https://maps.app.goo.gl/vbecnWhnqyeKaab3A" target="_blank" class="inline-flex items-center justify-center px-6 py-3 bg-white text-gray-900 text-xs uppercase tracking-wider font-semibold rounded-full hover:bg-opacity-90 transition shadow-md">
            Open in Google Maps
          </a>
        </div>
      </div>

      <div class="bg-white p-4 pb-6 rounded-3xl shadow-xl border border-white overflow-hidden relative">
        <!-- Efek grayscale dan contrast-[1.1] sudah dihapus agar warna map kembali normal -->
        <div class="w-full h-[380px] rounded-2xl overflow-hidden relative">
          <iframe
            class="w-full h-full border-0"
            src="{{ $siteContact->map_iframe_url ?: 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3983.1455146526664!2d128.93671319999999!3d-3.3141782!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d6b99b76ac0fb93%3A0xbaafbc1bbad7d467!2sLounusa%20Beach%20Resort!5e0!3m2!1sen!2sid!4v1768576185859!5m2!1sen!2sid' }}"
            loading="lazy"
            allowfullscreen=""
            referrerpolicy="no-referrer-when-downgrade">
          </iframe>
        </div>
    </div>
  </section>

  <footer class="bg-[#0A141A] text-white/60 py-16 px-8 text-sm border-t border-white/5">
    <div class="max-w-7xl mx-auto grid grid-cols-2 md:grid-cols-4 gap-10 mb-12">
      <div class="space-y-4 col-span-2 md:col-span-1">
        <h4 class="text-white text-lg font-serif-luxury tracking-widest">Lounusa</h4>
        <p class="text-xs font-light leading-relaxed max-w-xs">
          A tropical sanctuary where luxury meets natural purity. Experience the authentic beauty of Maluku's coastline.
        </p>
      </div>
      <div class="space-y-3">
        <h5 class="text-white text-xs uppercase tracking-wider font-semibold">Explore</h5>
        <ul class="space-y-2 text-xs font-light">
          <li><a href="/profil" class="hover:text-white transition">About Us</a></li>
          <li><a href="/fasilitas" class="hover:text-white transition">Facilities</a></li>
          <li><a href="/kamar-laut" class="hover:text-white transition">Rooms</a></li>
        </ul>
      </div>
      <div class="space-y-3">
        <h5 class="text-white text-xs uppercase tracking-wider font-semibold">Discovery</h5>
        <ul class="space-y-2 text-xs font-light">
          <li><a href="/contact" class="hover:text-white transition">Location</a></li>
        </ul>
      </div>
      <div class="space-y-3">
        <h5 class="text-white text-xs uppercase tracking-wider font-semibold">Connect</h5>
        <div class="flex gap-4 text-xs font-light">
          <a href="https://wa.me/{{ $waNumber }}" target="_blank" class="btn-primary hover:text-white transition"> Check Availability via WhatsApp </a>
        </div>
      </div>
    </div>
    
    <div class="max-w-7xl mx-auto pt-8 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-4 text-xs font-light">
      <p>© 2026 Lounusa Beach Resort. All rights reserved.</p>
    </div>
  </footer>

  <a href="https://wa.me/{{ $waNumber }}" target="_blank" class="fixed bottom-6 right-6 bg-[#00AEC7] text-white p-4 rounded-full shadow-xl hover:scale-110 transition z-50">
    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.411 0 11.989 0c3.183.001 6.177 1.242 8.432 3.499 2.254 2.256 3.493 5.252 3.492 8.435-.005 6.581-5.356 11.93-11.932 11.93-1.999-.001-3.965-.503-5.714-1.46L0 24zm6.298-3.662l.365.217c1.614.958 3.473 1.464 5.37 1.465 5.437 0 9.858-4.403 9.862-9.84a9.785 9.785 0 0 0-2.87-6.934 9.792 9.792 0 0 0-6.953-2.868c-5.441 0-9.862 4.405-9.866 9.843-.001 2.01.527 3.974 1.53 5.723l.238.411-1.01 3.693 3.794-.982z"/></svg>
  </a>

</body>
</html>