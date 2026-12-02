<div class="min-h-screen flex flex-col justify-center items-center py-12 px-4 sm:px-6 lg:px-8 bg-simpra-bg">
    <div class="w-full sm:max-w-md px-6 py-8 bg-simpra-card shadow-xl border border-simpra-line rounded-3xl relative z-10 text-center">
        
        <!-- Header -->
        <div class="mb-6">
            <span class="inline-flex items-center px-3.5 py-1.5 bg-simpra-badge text-simpra-purple-dark rounded-full text-xs font-semibold border border-simpra-purple-dark/10 mb-3">
                Pilih Destinasi
            </span>
            <h1 class="text-2xl font-extrabold text-simpra-navy tracking-tight">Masuk Sebagai Apa?</h1>
            <p class="text-xs text-simpra-muted mt-1.5">Pilih ruang kerja yang ingin Anda akses saat ini.</p>
        </div>

        <!-- Tombol Pilihan Destinasi -->
        <div class="space-y-3.5">

            <!-- OPSI 1: SUPERADMIN (Hanya muncul jika role superadmin) -->
            @if(auth()->user()->role === 'superadmin')
                <button 
                    wire:click="goTo('superadmin')"
                    wire:loading.attr="disabled"
                    type="button"
                    class="w-full min-h-[52px] p-4 flex items-center justify-between bg-simpra-bg hover:bg-simpra-purple text-simpra-navy hover:text-white rounded-2xl border border-simpra-border hover:border-simpra-purple transition-all duration-200 group cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-simpra-purple focus-visible:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed">
                    <div class="flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-simpra-badge text-simpra-purple-dark group-hover:bg-white group-hover:text-simpra-purple flex items-center justify-center transition-colors shrink-0">
                            <!-- SVG Superadmin (Shield & Crown) -->
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                <path d="m9 12 2 2 4-4"/>
                            </svg>
                        </div>
                        <div class="text-left">
                            <h2 class="text-sm font-bold leading-snug">Panel Superadmin</h2>
                            <p class="text-[12px] opacity-80 font-normal">Akses penuh ke seluruh sistem</p>
                        </div>
                    </div>
                    <!-- Panah Navigasi -->
                    <svg class="w-5 h-5 transition-transform duration-200 group-hover:translate-x-1 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m9 18 6-6-6-6"/>
                    </svg>
                </button>
            @endif

            <!-- OPSI 2: ADMIN / DOSEN -->
            <button 
                wire:click="goTo('admin')"
                wire:loading.attr="disabled"
                type="button"
                class="w-full min-h-[52px] p-4 flex items-center justify-between bg-simpra-bg hover:bg-simpra-purple text-simpra-navy hover:text-white rounded-2xl border border-simpra-border hover:border-simpra-purple transition-all duration-200 group cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-simpra-purple focus-visible:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-simpra-badge text-simpra-purple-dark group-hover:bg-white group-hover:text-simpra-purple flex items-center justify-center transition-colors shrink-0">
                        <!-- SVG Admin / Dosen (User Management & Presentation) -->
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <div class="text-left">
                        <h2 class="text-sm font-bold leading-snug">Panel Dosen / Admin</h2>
                        <p class="text-[12px] opacity-80 font-normal">Kelola kelas, materi, & kuis</p>
                    </div>
                </div>
                <!-- Panah Navigasi -->
                <svg class="w-5 h-5 transition-transform duration-200 group-hover:translate-x-1 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m9 18 6-6-6-6"/>
                </svg>
            </button>

            <!-- OPSI 3: SISWA -->
            <button 
                wire:click="goTo('siswa')"
                wire:loading.attr="disabled"
                type="button"
                class="w-full min-h-[52px] p-4 flex items-center justify-between bg-simpra-bg hover:bg-simpra-purple text-simpra-navy hover:text-white rounded-2xl border border-simpra-border hover:border-simpra-purple transition-all duration-200 group cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-simpra-purple focus-visible:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-simpra-badge text-simpra-purple-dark group-hover:bg-white group-hover:text-simpra-purple flex items-center justify-center transition-colors shrink-0">
                        <!-- SVG Siswa (Graduation Cap / Toga Pembelajaran) -->
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                        </svg>
                    </div>
                    <div class="text-left">
                        <h2 class="text-sm font-bold leading-snug">Dashboard Siswa</h2>
                        <p class="text-[12px] opacity-80 font-normal">Area belajar & latihan VR</p>
                    </div>
                </div>
                <!-- Panah Navigasi -->
                <svg class="w-5 h-5 transition-transform duration-200 group-hover:translate-x-1 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m9 18 6-6-6-6"/>
                </svg>
            </button>

        </div>

        <!-- Tombol Logout -->
        <div class="mt-6 pt-4 border-t border-simpra-line flex justify-center">
            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <button 
                    type="submit" 
                    class="w-full min-h-[40px] px-4 py-2 text-xs font-bold text-red-600 hover:text-red-700 hover:bg-red-50 rounded-xl transition-colors duration-150 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500">
                    Keluar / Sign Out
                </button>
            </form>
        </div>

    </div>
</div>