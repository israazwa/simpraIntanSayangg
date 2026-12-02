@props([
    'title' => 'Dashboard Mahasiswa',
    'description' => 'Ringkasan progres belajar, rekomendasi latihan, dan status simulator.'
])

<header class="bg-white/90 backdrop-blur-md border-b border-[#E2E8F0] px-4 sm:px-6 py-3 sm:py-4 flex items-center justify-between sticky top-0 z-30 transition-all duration-300">
    <!-- Bagian Kiri: Hamburger Button + Title/Description -->
    <div class="flex items-center gap-2.5 sm:gap-4 min-w-0 pr-2">
        <button type="button" 
                @click="sidebarOpen = !sidebarOpen" 
                title="Toggle Navigation"
                class="p-1.5 sm:p-2 text-slate-600 hover:text-indigo-600 rounded-xl hover:bg-indigo-50/80 transition-all duration-200 cursor-pointer flex items-center justify-center shrink-0 active:scale-95">
            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <div class="min-w-0">
            <h1 class="text-sm sm:text-xl font-extrabold text-[#0F172A] tracking-tight truncate leading-tight">
                {{ $title }}
            </h1>
            <p class="hidden sm:block text-xs text-slate-500 mt-0.5 font-medium truncate">
                {{ $description }}
            </p>
        </div>
    </div>

    <!-- Bagian Kanan: Trigger Gabungan (Nama + Role + Avatar) dengan Staggered Dropdown Elegan -->
    <div class="relative shrink-0" x-data="{ userMenuOpen: false }">
        
        <!-- Trigger Button -->
        <button type="button" 
                @click="userMenuOpen = !userMenuOpen" 
                @click.outside="userMenuOpen = false"
                class="flex items-center gap-2.5 sm:gap-3 p-1.5 sm:px-3 sm:py-1.5 rounded-2xl hover:bg-slate-100/80 border border-transparent hover:border-slate-200/70 transition-all duration-300 cursor-pointer group focus:outline-none">
            
            <!-- Teks Info User (Desktop) -->
            <div class="text-right hidden sm:block">
                <h4 class="text-xs font-extrabold text-[#0F172A] group-hover:text-indigo-600 transition-colors leading-tight">
                    {{ auth()->user()->name ?? 'Mahasiswa' }}
                </h4>
                <p class="text-[10px] text-slate-500 font-bold uppercase tracking-wider mt-0.5">Mahasiswa</p>
            </div>

            <!-- Avatar Image dengan Spinning Border Gradient & Hover Scale -->
            <div class="relative p-[2px] w-8 h-8 sm:w-10 sm:h-10 rounded-full flex items-center justify-center shrink-0 overflow-hidden shadow-2xs group-hover:shadow-md transition-all">
                <span class="absolute inset-[-100%] animate-[spin_3s_linear_infinite] bg-[conic-gradient(from_0deg,#4285F4,#EA4335,#FBBC05,#34A853,#4285F4)]"></span>
                <span class="relative w-full h-full rounded-full bg-white p-[2px] flex items-center justify-center overflow-hidden">
                    <img src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : asset('default.png') }}" 
                         onerror="this.onerror=null; this.src='{{ asset('default.png') }}';" 
                         alt="{{ auth()->user()->name }}" 
                         class="w-full h-full rounded-full object-cover shrink-0 group-hover:scale-110 transition-transform duration-300">
                </span>
            </div>

            <!-- Chevron Arrow Indicator -->
            <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-indigo-600 transition-transform duration-300 hidden sm:block" 
                 :class="userMenuOpen ? 'rotate-180' : ''" 
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>

        <!-- Container Dropdown Utama -->
        <div x-show="userMenuOpen"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
             class="absolute right-0 mt-2.5 w-60 bg-white rounded-2xl border border-slate-200/80 shadow-2xl py-2 z-50 divide-y divide-slate-100 overflow-hidden"
             x-cloak>
            
            <!-- Item 1: Info Detail User (Delay 75ms) -->
            <div x-show="userMenuOpen"
                 x-transition:enter="transition ease-out duration-400 delay-75"
                 x-transition:enter-start="opacity-0 translate-y-4"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="px-4 py-3 bg-slate-50/50">
                <p class="text-xs font-bold text-[#0F172A] truncate">{{ auth()->user()->name ?? 'Mahasiswa SIMPRA' }}</p>
                <p class="text-[10px] text-slate-500 font-medium truncate mt-0.5">{{ auth()->user()->email ?? 'siswa@simpra.ac.id' }}</p>
            </div>

            <!-- Item 2: Opsi Edit Profil (Delay 150ms) -->
            <div x-show="userMenuOpen"
                 x-transition:enter="transition ease-out duration-400 delay-150"
                 x-transition:enter-start="opacity-0 translate-y-4"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="py-1">
                <a href="{{ route('profile') }}" 
                   wire:navigate
                   class="flex items-center gap-3 px-4 py-2.5 text-xs font-bold text-slate-600 hover:text-indigo-600 hover:bg-indigo-50/60 transition-colors group">
                    <svg class="w-4 h-4 text-slate-400 group-hover:text-indigo-600 group-hover:scale-110 transition-all duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span>Edit Profil</span>
                </a>
            </div>

            <!-- Item 3: Logout Button (Delay 200ms) -->
            <div x-show="userMenuOpen"
                 x-transition:enter="transition ease-out duration-400 delay-200"
                 x-transition:enter-start="opacity-0 translate-y-4"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="py-1">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" 
                            class="w-full flex items-center gap-3 px-4 py-2.5 text-xs font-bold text-rose-600 hover:bg-rose-50/80 transition-colors cursor-pointer text-left group">
                        <svg class="w-4 h-4 text-rose-500 group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>Keluar (Logout)</span>
                    </button>
                </form>
            </div>

        </div>
    </div>
</header>