<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lounusa Resort - Admin Dashboard</title>
    
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..700;1,400..700&display=swap');
        .font-serif-luxury {
            font-family: 'Playfair Display', Georgia, serif;
        }
    </style>
</head>
<body class="bg-[#F9F6F0] font-sans text-gray-800 flex h-screen overflow-hidden">

    <aside class="w-64 bg-[#0B2530] text-white flex flex-col justify-between p-6 shrink-0 overflow-y-auto">
        <div>
            <div class="mb-8">
                <h1 class="text-white text-lg font-medium tracking-widest font-serif-luxury">Lounusa Resort</h1>
                <p class="text-[10px] text-gray-400 font-light tracking-wider uppercase mt-0.5">Admin Dashboard</p>
            </div>

            <nav class="space-y-1">
                <!-- DASHBOARD -->
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-xs tracking-wider uppercase transition {{ request()->routeIs('admin.dashboard*') ? 'bg-[#C2A878] text-[#0B2530] font-bold shadow-sm' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
                    <span>Dashboard</span>
                </a>

                <!-- ABOUT US -->
                <a href="{{ route('admin.about') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-xs tracking-wider uppercase transition {{ request()->routeIs('admin.about*') ? 'bg-[#C2A878] text-[#0B2530] font-bold shadow-sm' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
                    <span>About Us</span>
                </a>

                <!-- WEBSITE CONTENT -->
                <a href="{{ route('admin.content') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-xs tracking-wider uppercase transition {{ request()->routeIs('admin.content*') ? 'bg-[#C2A878] text-[#0B2530] font-bold shadow-sm' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
                    <span>Website Content</span>
                </a>

                <!-- ROOM LISTINGS (Tetap Highlight saat di admin.rooms, admin.rooms.edit, admin.rooms.create, dll) -->
                <a href="{{ route('admin.rooms') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-xs tracking-wider uppercase transition {{ request()->routeIs('admin.rooms*') ? 'bg-[#C2A878] text-[#0B2530] font-bold shadow-sm' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
                    <span>Room Listings</span>
                </a>

                <!-- CONTACT INFO -->
                <a href="{{ route('admin.contact') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-xs tracking-wider uppercase transition {{ request()->routeIs('admin.contact*') ? 'bg-[#C2A878] text-[#0B2530] font-bold shadow-sm' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
                    <span>Contact Info</span>
                </a>

                @if (auth()->user()?->isAdmin())
                <p class="px-4 pt-5 pb-1 text-[9px] text-white/40 uppercase tracking-[0.2em]">Keamanan</p>
                <a href="{{ route('admin.users.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-xs tracking-wider uppercase transition {{ request()->routeIs('admin.users*') ? 'bg-[#C2A878] text-[#0B2530] font-bold shadow-sm' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
                    <span>Users & Role</span>
                </a>
                <a href="{{ route('admin.audit.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-xs tracking-wider uppercase transition {{ request()->routeIs('admin.audit*') ? 'bg-[#C2A878] text-[#0B2530] font-bold shadow-sm' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
                    <span>Audit Log</span>
                </a>
                <a href="{{ route('admin.backups.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-xs tracking-wider uppercase transition {{ request()->routeIs('admin.backups*') ? 'bg-[#C2A878] text-[#0B2530] font-bold shadow-sm' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
                    <span>Backup & Restore</span>
                </a>
                @endif
            </nav>
        </div>

        <!-- LIHAT WEBSITE, GANTI PASSWORD & LOGOUT -->
        <div class="pt-4 border-t border-gray-800 space-y-1">
            <a href="{{ route('admin.password.edit') }}"
               class="w-full flex items-center justify-between px-4 py-2.5 rounded-xl text-xs tracking-wider uppercase transition {{ request()->routeIs('admin.password*') ? 'text-[#C2A878]' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
                <span>Ganti Password</span>
            </a>
            <a href="{{ route('home') }}" target="_blank"
               class="w-full flex items-center justify-between px-4 py-2.5 rounded-xl text-xs tracking-wider uppercase text-white/70 hover:bg-white/5 hover:text-white transition">
                <span>Lihat Website</span>
                <span aria-hidden="true">↗</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-between px-4 py-2.5 rounded-xl text-xs tracking-wider uppercase text-red-400 hover:bg-red-500/10 transition">
                    <span>Logout</span>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l3 3m0 0l-3 3m3-3H8.25" />
                    </svg>
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 flex flex-col overflow-y-auto">
        <header class="bg-white border-b border-gray-200 px-8 py-5 flex justify-between items-center shadow-sm shrink-0">
            <h2 class="text-lg font-medium text-gray-800 tracking-wide font-serif-luxury">@yield('page_title', 'Overview')</h2>
            <div class="flex items-center gap-3">
                <div class="text-right">
                    <p class="text-xs font-semibold text-gray-700 tracking-wide uppercase">{{ auth()->user()->name ?? 'Admin' }}</p>
                    <p class="text-[10px] text-gray-400 font-light">{{ auth()->user()?->roleLabel() }}</p>
                </div>
                <div class="w-9 h-9 bg-[#0B2530] text-white rounded-full flex items-center justify-center font-bold text-xs">
                    {{ strtoupper(substr(auth()->user()->name ?? 'ADM', 0, 3)) }}
                </div>
            </div>
        </header>

        <div class="p-8 max-w-7xl w-full mx-auto">
            @if (session('warning'))
                <div class="mb-6 bg-amber-50 border border-amber-200 text-amber-800 text-xs font-medium px-4 py-3 rounded-xl">
                    {{ session('warning') }}
                </div>
            @endif
            @yield('content')
        </div>
    </main>

</body>
</html>