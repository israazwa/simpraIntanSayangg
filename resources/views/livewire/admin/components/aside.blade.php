<div x-data="{ mobileOpen: false }" class="relative font-sans select-none shrink-0">

    <div class="lg:hidden flex items-center justify-between px-4 py-3 bg-white border-b border-simpra-line sticky top-0 z-30">
        <div class="flex items-center gap-2.5">
            <img src="{{ asset('logo.png') }}" 
                 alt="SIMPRA Logo" 
                 class="w-8 h-8 rounded-lg object-cover shadow-xs" />
            <span class="text-sm font-black text-simpra-navy tracking-tight">SIMPRA</span>
        </div>

        <button type="button" 
                x-data="{ loading: false }"
                x-on:click="loading = true; mobileOpen = !mobileOpen; setTimeout(() => loading = false, 200)"
                :disabled="loading"
                class="p-2 rounded-xl text-simpra-navy hover:bg-simpra-bg border border-simpra-border transition cursor-pointer disabled:opacity-60"
                title="Buka Menu">
            <svg x-show="loading" x-cloak class="w-5 h-5 animate-spin text-simpra-purple" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <svg x-show="!loading && !mobileOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            <svg x-show="!loading && mobileOpen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <div x-show="mobileOpen" 
         x-transition:enter="transition-opacity ease-linear duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         x-on:click="mobileOpen = false"
         class="fixed inset-0 bg-simpra-navy/40 backdrop-blur-xs z-40 lg:hidden"
         x-cloak>
    </div>

    <aside :class="mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed lg:sticky top-0 left-0 z-50 w-64 bg-white border-r border-simpra-line h-screen shrink-0 transition-transform duration-300 ease-in-out flex flex-col justify-between">
        
        <div class="p-6 space-y-7 overflow-y-auto">
            
            <div class="flex items-center justify-between px-1">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('logo.png') }}" 
                         alt="SIMPRA Logo" 
                         class="w-9 h-9 rounded-xl object-cover shadow-xs" />
                    <div class="flex flex-col">
                        <span class="text-sm font-black text-simpra-navy tracking-tight leading-none">SIMPRA</span>
                        <span class="text-[10px] font-bold text-simpra-muted tracking-wider uppercase mt-1">Admin Portal</span>
                    </div>
                </div>

                <button type="button" 
                        x-data="{ closing: false }"
                        x-on:click="closing = true; mobileOpen = false; setTimeout(() => closing = false, 200)"
                        :disabled="closing"
                        class="lg:hidden text-simpra-muted hover:text-simpra-navy cursor-pointer disabled:opacity-60">
                    <svg x-show="closing" x-cloak class="w-5 h-5 animate-spin text-simpra-purple" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <svg x-show="!closing" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="p-4 rounded-2xl space-y-3 transition-all duration-200 border border-simpra-border bg-slate-50/50 hover:border-simpra-purple/30">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-simpra-muted">Kelas Aktif</span>
                    @if($activeClass)
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse" title="Kelas Aktif"></span>
                    @endif
                </div>

                @if($activeClass)
                    <div class="space-y-2">
                        <h4 class="text-xs font-black text-simpra-navy line-clamp-1" title="{{ $activeClass->name }}">
                            {{ $activeClass->name }}
                        </h4>

                        <div x-data="{ 
                                showCode: false, 
                                copied: false,
                                toggling: false,
                                copying: false,
                                toggleCode() {
                                    this.toggling = true;
                                    this.showCode = !this.showCode;
                                    setTimeout(() => this.toggling = false, 150);
                                },
                                async copyCode() {
                                    this.copying = true;
                                    try {
                                        await navigator.clipboard.writeText('{{ $activeClass->class_code }}');
                                        this.copied = true;
                                        setTimeout(() => this.copied = false, 2000);
                                    } finally {
                                        this.copying = false;
                                    }
                                }
                             }" 
                             class="flex items-center justify-between px-2.5 py-1.5 bg-white rounded-xl border border-simpra-border text-xs font-mono">
                            
                            <span class="font-extrabold tracking-wider" 
                                  :class="showCode ? 'text-simpra-purple-dark font-mono' : 'text-slate-400 font-sans'">
                                <template x-if="showCode">
                                    <span>{{ $activeClass->class_code }}</span>
                                </template>
                                <template x-if="!showCode">
                                    <span>••••••</span>
                                </template>
                            </span>

                            <div class="flex items-center gap-1">
                                <button type="button" 
                                        x-on:click="toggleCode()"
                                        :disabled="toggling"
                                        class="p-1 rounded-md text-slate-400 hover:text-simpra-navy hover:bg-simpra-bg transition cursor-pointer disabled:opacity-60"
                                        :title="showCode ? 'Sembunyikan Kode' : 'Lihat Kode Unik'">
                                    <svg x-show="toggling" x-cloak class="w-3.5 h-3.5 animate-spin text-simpra-purple" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <svg x-show="!toggling && !showCode" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <svg x-show="!toggling && showCode" x-cloak class="w-3.5 h-3.5 text-simpra-purple" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858-5.908a10.018 10.018 0 013.682-.863c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m-1.503-1.503A3 3 0 0012 15a2.99 2.99 0 01-1.066-.197m-2.188-2.188A3 3 0 0112 9c.38 0 .74.07 1.066.197M3 3l18 18"/>
                                    </svg>
                                </button>

                                <button type="button" 
                                        x-on:click="copyCode()"
                                        :disabled="copying"
                                        class="p-1 rounded-md transition cursor-pointer disabled:opacity-60"
                                        :class="copied ? 'text-emerald-600 bg-emerald-50' : 'text-slate-400 hover:text-simpra-purple hover:bg-simpra-bg'"
                                        :title="copied ? 'Tersalin!' : 'Salin Kode Unik'">
                                    <svg x-show="copying" x-cloak class="w-3.5 h-3.5 animate-spin text-simpra-purple" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <svg x-show="!copying && !copied" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                    <svg x-show="!copying && copied" x-cloak class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                @else
                    <p class="text-xs font-bold text-rose-500 italic">Belum ada kelas dipilih</p>
                @endif

                <a href="{{ route('admin.select-class') }}" 
                   wire:navigate
                   x-data="{ loading: false }"
                   x-on:click="loading = true"
                   :class="loading ? 'pointer-events-none opacity-75' : ''"
                   class="w-full inline-flex items-center justify-center gap-2 py-2 px-3 bg-white hover:bg-simpra-purple hover:text-white border border-simpra-border text-simpra-navy font-bold text-xs rounded-xl shadow-2xs transition-all duration-200 active:scale-95 cursor-pointer">
                    <svg x-show="loading" x-cloak class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <svg x-show="!loading" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                    </svg>
                    <span x-text="loading ? 'Memuat...' : '{{ $activeClass ? 'Ganti Kelas' : 'Pilih Kelas' }}'">{{ $activeClass ? 'Ganti Kelas' : 'Pilih Kelas' }}</span>
                </a>
            </div>

            <nav class="space-y-1">
                <span class="block px-3 text-[10px] font-extrabold uppercase tracking-widest text-simpra-muted mb-2">Navigasi</span>

                <a href="{{ route('admin.dashboard') }}" 
                   wire:navigate
                   x-data="{ loading: false }"
                   x-on:click="loading = true"
                   :class="loading ? 'pointer-events-none opacity-75' : ''"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-simpra-purple/10 text-simpra-purple-dark font-extrabold' : 'text-slate-600 hover:bg-simpra-bg hover:text-simpra-navy' }}">
                    <svg x-show="loading" x-cloak class="w-4 h-4 shrink-0 animate-spin text-simpra-purple" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <svg x-show="!loading" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.materi-pembelajaran') }}"
                   wire:navigate
                   x-data="{ loading: false }"
                   x-on:click="loading = true"
                   :class="loading ? 'pointer-events-none opacity-75' : ''"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all duration-200 {{ request()->routeIs('admin.materi-pembelajaran') ? 'bg-simpra-purple/10 text-simpra-purple-dark font-extrabold' : 'text-slate-600 hover:bg-simpra-bg hover:text-simpra-navy' }}">
                    <svg x-show="loading" x-cloak class="w-4 h-4 shrink-0 animate-spin text-simpra-purple" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <svg x-show="!loading" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    <span>Materi Pembelajaran</span>
                </a>

                <a href="{{ route('admin.nilai') }}" 
                   wire:navigate 
                   x-data="{ loading: false }"
                   x-on:click="loading = true"
                   :class="loading ? 'pointer-events-none opacity-75' : ''"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-xs font-bold transition duration-150 {{ request()->routeIs('admin.nilai') ? 'bg-simpra-purple/10 text-simpra-purple-dark font-extrabold' : 'text-slate-600 hover:bg-simpra-bg hover:text-simpra-navy' }}">
                    <svg x-show="loading" x-cloak class="w-4 h-4 shrink-0 animate-spin text-simpra-purple" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <svg x-show="!loading" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <span>Rekapitulasi Nilai</span>
                </a>

                <a href="{{ route('admin.daftar-mahasiswa') }}"
                   wire:navigate
                   x-data="{ loading: false }"
                   x-on:click="loading = true"
                   :class="loading ? 'pointer-events-none opacity-75' : ''"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all duration-200 {{ request()->routeIs('admin.daftar-mahasiswa') ? 'bg-simpra-purple/10 text-simpra-purple-dark font-extrabold' : 'text-slate-600 hover:bg-simpra-bg hover:text-simpra-navy' }}">
                    <svg x-show="loading" x-cloak class="w-4 h-4 shrink-0 animate-spin text-simpra-purple" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <svg x-show="!loading" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <span>Daftar Mahasiswa</span>
                </a>
            </nav>
        </div>

        <div class="pb-24 lg:pb-8 p-4 border-t border-simpra-line bg-white">

            <a href="{{ route('destination') }}" 
               x-data="{ loading: false }"
               x-on:click="loading = true"
               :class="loading ? 'pointer-events-none opacity-75' : ''"
               class="flex items-center gap-2.5 px-3 py-2 mb-3 rounded-xl font-bold text-xs text-simpra-muted hover:bg-simpra-card hover:text-simpra-purple transition border border-transparent hover:border-simpra-line">
                <svg x-show="loading" x-cloak class="w-4 h-4 animate-spin text-simpra-purple" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <svg x-show="!loading" class="w-4 h-4 text-simpra-purple" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                </svg>
                <span x-text="loading ? 'Mengalihkan...' : 'Ganti Destinasi'">Ganti Destinasi</span>
            </a>

            <div class="pt-3 border-t border-simpra-line flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <img src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : asset('default.png') }}" 
                        onerror="this.onerror=null; this.src='{{ asset('default.png') }}';" 
                        alt="{{ auth()->user()->name }}" 
                        class="w-10 h-10 rounded-full object-cover border border-slate-200 shrink-0">
                    <div class="min-w-0 leading-tight">
                        <h4 class="text-xs font-bold text-simpra-navy truncate">{{ auth()->user()->name }}</h4>
                        <p class="text-[10px] text-simpra-muted truncate mt-0.5">{{ auth()->user()->email }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}" x-data="{ submitting: false }" x-on:submit="submitting = true" class="shrink-0">
                    @csrf
                    <button type="submit" 
                            :disabled="submitting"
                            title="Keluar"
                            class="p-2 rounded-xl text-rose-600 hover:bg-rose-50 transition cursor-pointer flex items-center justify-center disabled:opacity-60">
                        <svg x-show="submitting" x-cloak class="w-4 h-4 animate-spin text-rose-600" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <svg x-show="!submitting" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>

    </aside>
</div>