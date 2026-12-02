<aside class="fixed lg:static top-0 bottom-0 left-0 z-50  bg-white border-r border-[#E2E8F0] h-screen flex flex-col justify-between shrink-0 shadow-xs transition-all duration-300 ease-in-out overflow-hidden pb-24 lg:pb-8"
       :class="sidebarOpen ? 'w-64 p-5' : 'w-0 p-0 border-none -translate-x-full lg:translate-x-0 lg:w-20 lg:p-4 lg:border-r'">
    
    <div class=" space-y-8 overflow-y-auto overflow-x-hidden pr-1 w-full">
        <!-- Logo SIMPRA Brand -->
        <div class="flex items-center gap-3 px-1">
            <div class="w-10 h-10 rounded-2xl flex items-center justify-center font-black text-xl shrink-0">
                <img src="{{ asset('logo.png') }}" 
                     alt="SIMPRA Logo" 
                     class="w-10 h-10 rounded-lg object-cover shadow-xs" />
            </div>
            <div class="whitespace-nowrap transition-all duration-300"
                 :class="sidebarOpen ? 'opacity-100 w-auto' : 'opacity-0 w-0 hidden lg:hidden'">
                <h2 class="text-lg font-black text-[#0F172A] tracking-wider leading-none">SIMPRA</h2>
                <p class="text-[9px] font-extrabold text-indigo-600 tracking-widest mt-1 uppercase">Belajar • Latihan • Mahir</p>
            </div>
        </div>

        <!-- Menu Navigasi Utama -->
        <nav class="space-y-1.5 whitespace-nowrap">
            <!-- Dashboard -->
            <a href="{{ route('siswa.dashboard') }}" wire:navigate 
               title="Dashboard"
               class="flex items-center gap-3.5 px-3.5 py-3 rounded-2xl font-bold text-xs transition-all duration-200 {{ request()->routeIs('siswa.dashboard') ? 'bg-indigo-50 text-indigo-700 shadow-xs' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span class="transition-all duration-300" :class="sidebarOpen ? 'inline' : 'hidden'">Dashboard</span>
            </a>

            <!-- Materi -->
            <a href="{{ url('siswa/materi') }}" wire:navigate 
               title="Materi"
               class="flex items-center gap-3.5 px-3.5 py-3 rounded-2xl font-bold text-xs transition-all duration-200 {{ request()->is('siswa/materi*') ? 'bg-indigo-50 text-indigo-700 shadow-xs' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span class="transition-all duration-300" :class="sidebarOpen ? 'inline' : 'hidden'">Materi</span>
            </a>

            <!-- VR Learning -->
            <a href="{{ url('/siswa/vr') }}" wire:navigate 
               title="VR Learning"
               class="flex items-center gap-3.5 px-3.5 py-3 rounded-2xl font-bold text-xs transition-all duration-200 {{ request()->is('siswa/vr*') ? 'bg-indigo-50 text-indigo-700 shadow-xs' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M4 7h16a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2h-4l-2-3h-4l-2 3H4a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2z"/></svg>
                <span class="transition-all duration-300" :class="sidebarOpen ? 'inline' : 'hidden'">VR Learning</span>
            </a>

            <!-- Evaluasi -->
            <a href="{{ url('/siswa/evaluasi') }}" wire:navigate 
               title="Evaluasi"
               class="flex items-center gap-3.5 px-3.5 py-3 rounded-2xl font-bold text-xs transition-all duration-200 {{ request()->is('siswa/evaluasi*') ? 'bg-indigo-50 text-indigo-700 shadow-xs' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                <span class="transition-all duration-300" :class="sidebarOpen ? 'inline' : 'hidden'">Evaluasi</span>
            </a>
        </nav>
    </div>

    <!-- AI Assistant Card (Hanya Tampil saat Sidebar Terbuka Lebar) -->
    <div x-show="sidebarOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         class="p-4 bg-slate-50 border border-slate-200/80 rounded-2xl space-y-1.5 shrink-0 w-full">
        <h4 class="text-xs font-bold text-[#0F172A]">AI Assistant</h4>
        <p class="text-[10px] text-slate-500 leading-relaxed font-medium">Chatbot tersedia di seluruh halaman untuk materi, panduan, dan feedback latihan.</p>
    </div>
    

</aside>