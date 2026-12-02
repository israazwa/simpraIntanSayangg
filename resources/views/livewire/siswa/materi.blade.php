<div class="h-full w-full flex overflow-hidden" 
     x-data="{ activeId: @entangle('activeLayoutId') }" 
     x-effect="
        if (activeId) {
            $nextTick(() => {
                let viewport = document.getElementById('materi-scroll-viewport');
                if (viewport) viewport.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }
     "
     x-init="
        Livewire.on('scroll-to-top', () => {
            let viewport = document.getElementById('materi-scroll-viewport');
            if (viewport) viewport.scrollTo({ top: 0, behavior: 'smooth' });
        });

        Livewire.on('close-mobile-aside', () => {
            if (window.innerWidth < 1024) {
                materiSidebarOpen = false;
            }
        });
     ">
    
    <!-- ASIDE DAFTAR ALUR MATERI -->
    @include('livewire.siswa.components.materi.aside')

    <!-- AREA WORKSPACE KANAN -->
    <div id="materi-scroll-viewport" class="flex-1 h-full overflow-y-auto min-w-0 bg-[#F8FAFC]">
        
        <!-- HEADER NON-STICKY -->
        <header class="bg-white border-b border-slate-200 px-4 sm:px-6 py-3.5 flex items-center justify-between shrink-0">
            <div class="flex items-center gap-3 min-w-0 pr-2">
                <button type="button" 
                        x-on:click.stop="materiSidebarOpen = !materiSidebarOpen" 
                        title="Buka/Tutup Daftar Materi"
                        class="p-2 text-slate-600 hover:text-indigo-600 rounded-xl hover:bg-slate-100 transition duration-150 cursor-pointer flex items-center justify-center shrink-0 touch-manipulation">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <div class="min-w-0">
                    <h1 class="text-sm sm:text-lg font-bold text-slate-900 tracking-tight truncate leading-tight">
                        {{ $activeLayout?->learnable?->title ?? 'Materi Pembelajaran' }}
                    </h1>
                    <p class="hidden sm:block text-xs text-slate-500 mt-0.5 truncate">
                        Pelajari modul dan selesaikan kuis secara berurutan.
                    </p>
                </div>
            </div>

            <!-- Profile Dropdown -->
            <div class="relative shrink-0" x-data="{ userMenuOpen: false }">
                <button type="button" 
                        x-on:click="userMenuOpen = !userMenuOpen" 
                        @click.outside="userMenuOpen = false"
                        class="flex items-center gap-2.5 sm:gap-3 p-1.5 sm:px-3 sm:py-1.5 rounded-xl hover:bg-slate-100 border border-transparent hover:border-slate-200 transition duration-150 cursor-pointer group focus:outline-none">
                    
                    <div class="text-right hidden sm:block">
                        <h4 class="text-xs font-bold text-slate-900 group-hover:text-indigo-600 transition-colors leading-tight">
                            {{ auth()->user()->name ?? 'Mahasiswa' }}
                        </h4>
                        <p class="text-[10px] text-slate-500 font-semibold uppercase tracking-wider mt-0.5">Mahasiswa</p>
                    </div>

                    <div class="relative p-[2px] w-8 h-8 sm:w-10 sm:h-10 rounded-full flex items-center justify-center shrink-0 overflow-hidden shadow-2xs group-hover:shadow-md transition-all">
                        <span class="absolute inset-[-100%] animate-[spin_3s_linear_infinite] bg-[conic-gradient(from_0deg,#4285F4,#EA4335,#FBBC05,#34A853,#4285F4)]"></span>
                        <span class="relative w-full h-full rounded-full bg-white p-[2px] flex items-center justify-center overflow-hidden">
                            <img src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : asset('default.png') }}" 
                                onerror="this.onerror=null; this.src='{{ asset('default.png') }}';" 
                                alt="{{ auth()->user()->name }}" 
                                class="w-full h-full rounded-full object-cover shrink-0 group-hover:scale-110 transition-transform duration-300">
                        </span>
                    </div>

                    <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-indigo-600 transition-transform duration-200 hidden sm:block" 
                         :class="userMenuOpen ? 'rotate-180' : ''" 
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div x-show="userMenuOpen"
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     class="absolute right-0 mt-2 w-56 bg-white rounded-xl border border-slate-200 shadow-lg py-1.5 z-50 divide-y divide-slate-100"
                     x-cloak>
                    
                    <div class="px-4 py-2.5">
                        <p class="text-xs font-bold text-slate-900 truncate">{{ auth()->user()->name ?? 'Mahasiswa' }}</p>
                        <p class="text-[11px] text-slate-500 truncate mt-0.5">{{ auth()->user()->email ?? 'siswa@simpra.ac.id' }}</p>
                    </div>

                    <div class="py-1">
                        <a href="{{ route('profile') }}" wire:navigate class="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-700 hover:text-indigo-600 hover:bg-slate-50 transition">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span>Edit Profil</span>
                        </a>
                    </div>

                    <div class="py-1">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 transition cursor-pointer text-left">
                                <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </header>

        <!-- KONTEN MATERI UTAMA -->
        <div class="p-4 sm:p-6 lg:p-8">
            @if($activeLayout)
                @if($activeLayout->learnable_type === 'App\Models\Material' || $activeLayout->learnable_type === App\Models\Material::class)
                    <livewire:siswa.components.materi.view-material
                    :material="$activeLayout->learnable"
                    :rendered-content="$renderedContent"
                    :class-id="$activeClass->id"
                    :is-last-material="$layouts->last()?->id === $activeLayout->id"
                    :key="'view-material-' . $activeLayout->id" />
                @else
                    <livewire:siswa.components.materi.view-quiz-dashboard 
                        :quiz="$activeLayout->learnable" 
                        :key="'quiz-dashboard-'.$activeLayout->id" />
                @endif
            @else
                <div class="h-64 flex flex-col items-center justify-center text-center p-8 space-y-3">
                    <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center font-bold">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <p class="text-xs font-bold text-slate-500">Pilih salah satu alur pembelajaran di sebelah kiri untuk mulai membaca.</p>
                </div>
            @endif
        </div>

    </div>
</div>