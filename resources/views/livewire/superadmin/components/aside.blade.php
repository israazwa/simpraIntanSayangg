<div x-data="{ 
        mobileMenuOpen: false, 
        navigatingTo: null,
        loggingOut: false
     }"
     x-on:livewire:navigated.window="navigatingTo = null; mobileMenuOpen = false">

    <header class="lg:hidden bg-simpra-card border-b border-simpra-line px-4 py-3 flex items-center justify-between sticky top-0 z-30">
        <a href="{{ route('superadmin.dashboard') }}" 
           wire:navigate
           @click="navigatingTo = 'dashboard'"
           class="flex items-center gap-2 active:scale-95 transition-transform">
            <span class="text-lg font-extrabold text-simpra-navy tracking-wide">SIMPRA</span>
            <span class="px-2 py-0.5 text-[10px] font-bold bg-simpra-badge text-simpra-purple-dark rounded-full">Superadmin</span>
        </a>
        
        <button @click="mobileMenuOpen = !mobileMenuOpen" 
                type="button" 
                class="p-2 rounded-xl bg-simpra-bg text-simpra-navy hover:text-simpra-purple active:scale-90 transition-all duration-200 focus:outline-none cursor-pointer"
                aria-label="Toggle Navigation">
            <svg x-show="!mobileMenuOpen" class="w-6 h-6 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h12M4 17h16" />
            </svg>
            <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6 transition-transform duration-200 rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </header>

    <div x-show="mobileMenuOpen" 
         x-transition:enter="transition-opacity ease-linear duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="mobileMenuOpen = false"
         class="fixed inset-0 bg-simpra-navy/50 backdrop-blur-xs z-40 lg:hidden"
         x-cloak></div>

    <aside :class="mobileMenuOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed lg:static top-0 left-0 bottom-0 z-50 w-64 bg-simpra-card border-r border-simpra-line flex flex-col justify-between transition-transform duration-300 ease-in-out h-full min-h-screen shrink-0">
        
        <div class="p-6 space-y-6">
            <div class="flex items-center justify-between">
                <a href="{{ route('superadmin.dashboard') }}" 
                   wire:navigate
                   @click="navigatingTo = 'dashboard'"
                   class="flex items-center gap-2 active:scale-95 transition-transform">
                    <span class="text-xl font-extrabold text-simpra-navy tracking-wide">SIMPRA</span>
                    <span class="px-2.5 py-0.5 text-[10px] font-bold bg-simpra-badge text-simpra-purple-dark rounded-full">SA Panel</span>
                </a>
                <button @click="mobileMenuOpen = false" 
                        type="button"
                        class="lg:hidden p-1.5 rounded-lg text-simpra-muted hover:text-simpra-navy hover:bg-simpra-bg active:scale-90 transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <nav class="space-y-1.5">
                <a href="{{ route('superadmin.dashboard') }}" 
                   wire:navigate
                   @click="navigatingTo = 'dashboard'"
                   class="group flex items-center justify-between px-3.5 py-2.5 rounded-2xl font-bold text-xs transition-all duration-200 active:scale-[0.98] {{ request()->routeIs('superadmin.dashboard') ? 'bg-simpra-purple text-white shadow-sm' : 'text-simpra-muted hover:bg-simpra-bg hover:text-simpra-navy' }}">
                    <div class="flex items-center gap-3">
                        <svg x-show="navigatingTo !== 'dashboard'" class="w-4 h-4 shrink-0 transition-transform duration-200 group-hover:scale-110 {{ request()->routeIs('superadmin.dashboard') ? 'text-white' : 'text-simpra-muted group-hover:text-simpra-purple' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <rect x="3" y="3" width="7" height="7" rx="1.5" stroke-width="2"/>
                            <rect x="14" y="3" width="7" height="7" rx="1.5" stroke-width="2"/>
                            <rect x="3" y="14" width="7" height="7" rx="1.5" stroke-width="2"/>
                            <rect x="14" y="14" width="7" height="7" rx="1.5" stroke-width="2"/>
                        </svg>
                        <svg x-show="navigatingTo === 'dashboard'" x-cloak class="w-4 h-4 shrink-0 animate-spin {{ request()->routeIs('superadmin.dashboard') ? 'text-white' : 'text-simpra-purple' }}" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                        </svg>
                        <span>Dashboard Utama</span>
                    </div>
                </a>

                <a href="{{ route('superadmin.vr-setting') }}" 
                   wire:navigate
                   @click="navigatingTo = 'vr-setting'"
                   class="group flex items-center justify-between px-3.5 py-2.5 rounded-2xl font-bold text-xs transition-all duration-200 active:scale-[0.98] {{ request()->routeIs('superadmin.vr-setting') ? 'bg-simpra-purple text-white shadow-sm' : 'text-simpra-muted hover:bg-simpra-bg hover:text-simpra-navy' }}">
                    <div class="flex items-center gap-3">
                        <svg x-show="navigatingTo !== 'vr-setting'" class="w-4 h-4 shrink-0 transition-transform duration-200 group-hover:scale-110 {{ request()->routeIs('superadmin.vr-setting') ? 'text-white' : 'text-simpra-muted group-hover:text-simpra-purple' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h14a2 2 0 012 2v6a2 2 0 01-2 2h-4.382a1 1 0 01-.894-.553l-1.448-2.894a.309.309 0 00-.552 0l-1.448 2.894A1 1 0 019.382 17H5a2 2 0 01-2-2V9z"/>
                            <circle cx="8" cy="12" r="1.5" stroke-width="2"/>
                            <circle cx="16" cy="12" r="1.5" stroke-width="2"/>
                        </svg>
                        <svg x-show="navigatingTo === 'vr-setting'" x-cloak class="w-4 h-4 shrink-0 animate-spin {{ request()->routeIs('superadmin.vr-setting') ? 'text-white' : 'text-simpra-purple' }}" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                        </svg>
                        <span>Pengaturan Modul VR</span>
                    </div>
                </a>

                <a href="{{ route('superadmin.ai-config') }}" 
                   wire:navigate 
                   x-data="{ 
                       isVerified: {{ (session()->has('ai_config_verified_until') && now()->timestamp < session('ai_config_verified_until')) ? 'true' : 'false' }} 
                   }"
                   @otp-verified.window="isVerified = true"
                   @click="navigatingTo = 'ai-config'"
                   class="group flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-xs font-bold transition-all duration-200 active:scale-[0.98] {{ request()->routeIs('superadmin.ai-config') ? 'bg-simpra-purple text-white shadow-sm' : 'text-simpra-muted hover:bg-simpra-bg hover:text-simpra-navy' }}">
                    <div class="flex items-center gap-3">
                        <svg x-show="navigatingTo !== 'ai-config'" class="w-4 h-4 shrink-0 transition-transform duration-200 group-hover:scale-110 {{ request()->routeIs('superadmin.ai-config') ? 'text-white' : 'text-simpra-muted group-hover:text-simpra-purple' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <rect x="4" y="4" width="16" height="16" rx="3" stroke-width="2"/>
                            <rect x="9" y="9" width="6" height="6" rx="1" stroke-width="2"/>
                            <path stroke-linecap="round" stroke-width="2" d="M9 1v3M15 1v3M9 20v3M15 20v3M20 9h3M20 14h3M1 9h3M1 14h3"/>
                        </svg>
                        <svg x-show="navigatingTo === 'ai-config'" x-cloak class="w-4 h-4 shrink-0 animate-spin {{ request()->routeIs('superadmin.ai-config') ? 'text-white' : 'text-simpra-purple' }}" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                        </svg>
                        <span>Pengaturan AI</span>
                    </div>
                    <template x-if="isVerified">
                        <svg class="w-3.5 h-3.5 shrink-0 {{ request()->routeIs('superadmin.ai-config') ? 'text-emerald-200' : 'text-emerald-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/>
                        </svg>
                    </template>
                    <template x-if="!isVerified">
                        <svg class="w-3.5 h-3.5 shrink-0 {{ request()->routeIs('superadmin.ai-config') ? 'text-rose-200' : 'text-rose-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </template>
                </a>

                <a href="{{ route('superadmin.kelola-admin') }}" 
                   wire:navigate
                   @click="navigatingTo = 'kelola-admin'"
                   class="group flex items-center justify-between px-3.5 py-2.5 rounded-2xl font-bold text-xs transition-all duration-200 active:scale-[0.98] {{ request()->routeIs('superadmin.kelola-admin') ? 'bg-simpra-purple text-white shadow-sm' : 'text-simpra-muted hover:bg-simpra-bg hover:text-simpra-navy' }}">
                    <div class="flex items-center gap-3">
                        <svg x-show="navigatingTo !== 'kelola-admin'" class="w-4 h-4 shrink-0 transition-transform duration-200 group-hover:scale-110 {{ request()->routeIs('superadmin.kelola-admin') ? 'text-white' : 'text-simpra-muted group-hover:text-simpra-purple' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        <svg x-show="navigatingTo === 'kelola-admin'" x-cloak class="w-4 h-4 shrink-0 animate-spin {{ request()->routeIs('superadmin.kelola-admin') ? 'text-white' : 'text-simpra-purple' }}" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                        </svg>
                        <span>Kelola Admin / Dosen</span>
                    </div>
                </a>

                <a href="{{ route('superadmin.users') }}" 
                   wire:navigate
                   @click="navigatingTo = 'users'"
                   class="group flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-xs font-bold transition-all duration-200 active:scale-[0.98] {{ request()->routeIs('superadmin.users') ? 'bg-simpra-purple text-white shadow-sm' : 'text-simpra-muted hover:bg-simpra-bg hover:text-simpra-navy' }}">
                    <div class="flex items-center gap-3">
                        <svg x-show="navigatingTo !== 'users'" class="w-4 h-4 shrink-0 transition-transform duration-200 group-hover:scale-110 {{ request()->routeIs('superadmin.users') ? 'text-white' : 'text-simpra-muted group-hover:text-simpra-purple' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <svg x-show="navigatingTo === 'users'" x-cloak class="w-4 h-4 shrink-0 animate-spin {{ request()->routeIs('superadmin.users') ? 'text-white' : 'text-simpra-purple' }}" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                        </svg>
                        <span>Manajemen Users</span>
                    </div>
                </a>
                <a href="{{ route('superadmin.chat-logs') }}"
                wire:navigate
                class="group flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-xs font-bold transition-all duration-200 active:scale-[0.98] {{ request()->routeIs('superadmin.chat-logs') ? 'bg-simpra-purple text-white shadow-sm' : 'text-simpra-muted hover:bg-simpra-bg hover:text-simpra-navy' }}">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('superadmin.chat-logs') ? 'text-white' : 'text-slate-400 group-hover:text-indigo-600' }}"
                        fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/>
                    </svg>
                    <span class="truncate">Chat Logs & Analitik AI</span>
                </a>
            </nav>
        </div>

        <div class="p-3 border-t border-simpra-line bg-simpra-bg/50 m-3 rounded-2xl space-y-2">
            <a href="{{ route('destination') }}" 
               wire:navigate
               @click="navigatingTo = 'destination'"
               class="group flex items-center gap-2.5 px-3 py-2 rounded-xl font-bold text-xs text-simpra-muted hover:bg-simpra-card hover:text-simpra-purple active:scale-[0.98] transition-all duration-200 border border-transparent hover:border-simpra-line">
                <svg x-show="navigatingTo !== 'destination'" class="w-4 h-4 text-simpra-purple transition-transform duration-300 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                </svg>
                <svg x-show="navigatingTo === 'destination'" x-cloak class="w-4 h-4 text-simpra-purple animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                </svg>
                <span>Ganti Destinasi</span>
            </a>

            <div class="pb-24 lg:pb-8 pt-3 border-t border-simpra-line flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <img src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : asset('default.png') }}" 
                         onerror="this.onerror=null; this.src='{{ asset('default.png') }}';" 
                         alt="{{ auth()->user()->name }}" 
                         class="w-10 h-10 rounded-full object-cover border border-simpra-line shrink-0">
                    
                    <div class="min-w-0 leading-tight">
                        <h4 class="text-xs font-bold text-simpra-navy truncate">{{ auth()->user()->name }}</h4>
                        <p class="text-[10px] text-simpra-muted truncate mt-0.5">{{ auth()->user()->email }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}" @submit="loggingOut = true" class="shrink-0">
                    @csrf
                    <button type="submit" 
                            title="Keluar"
                            :disabled="loggingOut"
                            class="p-2 rounded-xl text-rose-600 hover:bg-rose-50 active:scale-90 transition-all duration-200 cursor-pointer flex items-center justify-center disabled:opacity-60">
                        <svg x-show="!loggingOut" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3" />
                        </svg>
                        <svg x-show="loggingOut" x-cloak class="w-4 h-4 animate-spin text-rose-600" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>
</div>