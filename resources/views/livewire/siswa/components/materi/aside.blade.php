<aside x-show="materiSidebarOpen" 
       x-transition:enter="transition ease-out duration-300 transform"
       x-transition:enter-start="-translate-x-full opacity-0"
       x-transition:enter-end="translate-x-0 opacity-100"
       x-transition:leave="transition ease-in duration-200 transform"
       x-transition:leave-start="translate-x-0 opacity-100"
       x-transition:leave-end="-translate-x-full opacity-0"
       class="w-80 h-full bg-white border-r border-slate-200 flex flex-col shrink-0 z-50 fixed lg:relative top-0 left-0 shadow-lg lg:shadow-none font-sans">

    <!-- HEADER ASIDE ALUR BELAJAR -->
    <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between shrink-0">
        <div class="flex items-center gap-3 min-w-0 pr-2">
            <a href="{{ route('siswa.dashboard') }}" 
               wire:navigate 
               title="Kembali ke Dashboard Utama"
               class="p-2 text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition duration-150 shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>

            <div class="min-w-0">
                <h3 class="text-xs font-bold text-slate-900 truncate leading-tight">
                    {{ $activeClass->name ?? 'Kelas Alur Belajar' }}
                </h3>
                <span class="text-[10px] font-bold uppercase tracking-wider text-indigo-600 mt-0.5 block">
                    Alur Belajar
                </span>
            </div>
        </div>

        <button type="button" 
                x-on:click="materiSidebarOpen = false" 
                class="p-1.5 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition duration-150 lg:hidden shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- INDIKATOR PROGRES BELAJAR -->
    <div class="p-4 border-b border-slate-100 bg-slate-50/50 shrink-0 space-y-2">
        <div class="flex items-center justify-between text-xs font-bold">
            <span class="text-slate-600">Progres Belajar</span>
            <span class="text-indigo-600">{{ $completedCount }} dari {{ count($layouts) }} Selesai</span>
        </div>
        @php
            $percentage = count($layouts) > 0 ? round(($completedCount / count($layouts)) * 100) : 0;
        @endphp
        <div class="w-full bg-slate-200 h-1.5 rounded-full overflow-hidden">
            <div class="bg-indigo-600 h-full rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
        </div>
    </div>

    <!-- LIST ITEM ALUR BELAJAR -->
    <div class="flex-1 overflow-y-auto p-3 space-y-2 pb-24 lg:pb-8">
        @foreach($layouts as $index => $layout)
            @php
                $isUnlocked = in_array($layout->id, $unlockedLayoutIds);
                $isCompleted = in_array($layout->id, $completedLayoutIds);
                $isActive = $activeLayoutId === $layout->id;
                $isMaterial = $layout->learnable_type === 'App\Models\Material' || $layout->learnable_type === App\Models\Material::class;
            @endphp

            <div x-show="materiSidebarOpen"
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="opacity-0 translate-y-3 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 style="transition-delay: {{ $loop->index * 60 }}ms;">

                <button type="button" 
                        wire:click="selectLayout({{ $layout->id }})"
                        x-on:click="if (window.innerWidth < 1024) materiSidebarOpen = false"
                        @if(!$isUnlocked) disabled @endif
                        class="w-full text-left p-3 rounded-xl border transition-all duration-200 flex items-center justify-between gap-3 group relative cursor-pointer disabled:cursor-not-allowed disabled:opacity-60
                               {{ $isActive 
                                    ? 'bg-indigo-600 border-indigo-600 text-white shadow-md shadow-indigo-200 scale-[1.01]' 
                                    : ($isCompleted 
                                        ? 'bg-emerald-50/60 border-emerald-200 text-emerald-950 hover:bg-emerald-100/60' 
                                        : ($isUnlocked 
                                            ? 'bg-white border-slate-200 text-slate-800 hover:border-indigo-200 hover:bg-slate-50' 
                                            : 'bg-slate-50 border-slate-200 text-slate-400')) }}">
                    
                    <div class="flex items-center gap-3 min-w-0 flex-1">
                        <div class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 font-bold text-xs transition-colors
                                    {{ $isActive 
                                        ? 'bg-white/20 text-white' 
                                        : ($isCompleted 
                                            ? 'bg-emerald-600 text-white' 
                                            : ($isUnlocked 
                                                ? 'bg-indigo-50 text-indigo-600 group-hover:bg-indigo-100' 
                                                : 'bg-slate-200 text-slate-400')) }}">
                            
                            @if($isCompleted)
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                            @elseif(!$isUnlocked)
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            @else
                                <span>{{ $loop->iteration }}</span>
                            @endif
                        </div>

                        <div class="min-w-0 flex-1">
                            <span class="text-[9px] font-bold uppercase tracking-wider block leading-none mb-1
                                         {{ $isActive 
                                            ? 'text-indigo-100' 
                                            : ($isCompleted 
                                                ? 'text-emerald-700' 
                                                : ($isUnlocked 
                                                    ? 'text-indigo-600' 
                                                    : 'text-slate-400')) }}">
                                {{ $isMaterial ? 'Modul' : strtoupper($layout->learnable->type ?? 'Kuis') }}
                            </span>
                            <h4 class="text-xs font-bold truncate leading-tight">
                                {{ $layout->learnable->title ?? 'Materi Belajar' }}
                            </h4>
                        </div>
                    </div>

                </button>
            </div>
        @endforeach
    </div>

</aside>