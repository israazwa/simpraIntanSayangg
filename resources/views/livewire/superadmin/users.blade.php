<div x-data="{ 
        tab: 'list',
        get indicatorStyle() {
            return this.tab === 'list' 
                ? 'left: 0.375rem; width: calc(50% - 0.375rem);' 
                : 'left: calc(50%); width: calc(50% - 0.375rem);';
        }
     }" 
     class="p-6 sm:p-8 space-y-6 max-w-7xl mx-auto font-sans">
    
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-extrabold text-[#1E1B4B]">Manajemen Pengguna (Users)</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola seluruh data pengguna, hak akses role, pendaftaran kelas, dan keamanan superadmin.</p>
        </div>  
        <!-- Toggle Switch Tab dengan Animasi Sliding Pill -->
        <div class="relative flex items-center p-1.5 bg-slate-200/80 rounded-2xl w-72 border border-slate-300/60 shadow-inner shrink-0">
            <div class="absolute top-1.5 bottom-1.5 bg-violet-600 rounded-xl shadow-md transition-all duration-300 ease-out"
                 :style="indicatorStyle"></div>

            <button type="button" 
                    @click="tab = 'list'" 
                    :class="tab === 'list' ? 'text-white' : 'text-slate-600 hover:text-slate-900'"
                    class="relative z-10 w-1/2 py-2 rounded-xl text-xs font-extrabold transition-colors duration-200 cursor-pointer flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                <span>Daftar User</span>
            </button>

            <button type="button" 
                    @click="tab = 'add'" 
                    :class="tab === 'add' ? 'text-white' : 'text-slate-600 hover:text-slate-900'"
                    class="relative z-10 w-1/2 py-2 rounded-xl text-xs font-extrabold transition-colors duration-200 cursor-pointer flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Tambah User</span>
            </button>
        </div>
    </div>

    <!-- Area Konten Utama dengan Transisi Slide & Fade -->
    <div class="relative">
        <!-- 1. Tampilan Tabel Daftar Pengguna -->
        <div x-show="tab === 'list'"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="opacity-0 -translate-x-4"
             x-transition:enter-end="opacity-100 translate-x-0"
             x-transition:leave="transition ease-in duration-150 transform"
             x-transition:leave-start="opacity-100 translate-x-0"
             x-transition:leave-end="opacity-0 -translate-x-4">
             <div class="mb-2">
                <livewire:superadmin.users.feature.user-export-toolbar />
             </div>
            <livewire:superadmin.users.components.user-table-list />
        </div>

        <!-- 2. Tampilan Form Accordion Tambah Pengguna -->
        <div x-show="tab === 'add'" 
             x-cloak 
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="opacity-0 translate-x-4"
             x-transition:enter-end="opacity-100 translate-x-0"
             x-transition:leave="transition ease-in duration-150 transform"
             x-transition:leave-start="opacity-100 translate-x-0"
             x-transition:leave-end="opacity-0 translate-x-4">
            <livewire:superadmin.users.components.user-accordion-form />
        </div>
    </div>

</div>