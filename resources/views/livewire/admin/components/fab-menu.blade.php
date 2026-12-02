<div>
    @if($activeClassId)
        <div x-data="{ open: false }" 
             @click.outside="open = false" 
             x-on:refresh-fab.window="$wire.$refresh()"
             class="font-sans">

            <div x-show="open"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="open = false"
                 class="fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-xs cursor-pointer"
                 x-cloak>
            </div>

            <div class="fixed bottom-10 right-8 sm:bottom-12 sm:right-12 z-50 flex flex-col items-end space-y-3">

                <div x-show="open"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-4 scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                     x-transition:leave-end="opacity-0 translate-y-4 scale-95"
                     class="flex flex-col items-end space-y-3 mb-2"
                     x-cloak>

                    @if(!$hasPretest)
                        <div class="flex items-center gap-3 group">
                            <span class="opacity-0 group-hover:opacity-100 transition-opacity duration-200 px-3 py-1.5 bg-slate-900/90 text-white text-[11px] font-semibold rounded-xl shadow-lg whitespace-nowrap pointer-events-none">
                                Buat Evaluasi Awal (Pre-Test)
                            </span>
                            <button type="button"
                                    @click="$dispatch('open-quiz-modal', { defaultType: 'pretest' }); open = false"
                                    class="flex items-center gap-2.5 px-4 py-2.5 bg-white hover:bg-amber-50 text-slate-800 border border-slate-200/90 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-200 active:scale-95 cursor-pointer">
                                <div class="p-1.5 rounded-xl bg-amber-100 text-amber-700 shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                    </svg>
                                </div>
                                <span class="text-xs font-bold text-slate-800">Pre-Test</span>
                            </button>
                        </div>
                    @endif

                    @if(!$hasPosttest)
                        <div class="flex items-center gap-3 group">
                            <span class="opacity-0 group-hover:opacity-100 transition-opacity duration-200 px-3 py-1.5 bg-slate-900/90 text-white text-[11px] font-semibold rounded-xl shadow-lg whitespace-nowrap pointer-events-none">
                                Buat Evaluasi Akhir (Post-Test)
                            </span>
                            <button type="button"
                                    @click="$dispatch('open-quiz-modal', { defaultType: 'posttest' }); open = false"
                                    class="flex items-center gap-2.5 px-4 py-2.5 bg-white hover:bg-emerald-50 text-slate-800 border border-slate-200/90 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-200 active:scale-95 cursor-pointer">
                                <div class="p-1.5 rounded-xl bg-emerald-100 text-emerald-700 shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                    </svg>
                                </div>
                                <span class="text-xs font-bold text-slate-800">Post-Test</span>
                            </button>
                        </div>
                    @endif

                    <div class="flex items-center gap-3 group">
                        <span class="opacity-0 group-hover:opacity-100 transition-opacity duration-200 px-3 py-1.5 bg-slate-900/90 text-white text-[11px] font-semibold rounded-xl shadow-lg whitespace-nowrap pointer-events-none">
                            Buat Latihan Sesi Sederhana
                        </span>
                        <button type="button"
                                @click="$dispatch('open-quiz-modal', { defaultType: 'quiz' }); open = false"
                                class="flex items-center gap-2.5 px-4 py-2.5 bg-white hover:bg-indigo-50 text-slate-800 border border-slate-200/90 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-200 active:scale-95 cursor-pointer">
                            <div class="p-1.5 rounded-xl bg-indigo-100 text-indigo-700 shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <span class="text-xs font-bold text-slate-800">Kuis Kelas</span>
                        </button>
                    </div>

                    <div class="flex items-center gap-3 group">
                        <span class="opacity-0 group-hover:opacity-100 transition-opacity duration-200 px-3 py-1.5 bg-slate-900/90 text-white text-[11px] font-semibold rounded-lg shadow-lg whitespace-nowrap pointer-events-none">
                            Tambah Berkas PDF / Materi Modul
                        </span>
                        <button type="button"
                                @click="$dispatch('open-material-modal'); open = false"
                                class="flex items-center gap-2.5 px-4 py-2.5 bg-white hover:bg-violet-50 text-slate-800 border border-slate-200/90 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-200 active:scale-95 cursor-pointer">
                            <div class="p-1.5 rounded-xl bg-violet-100 text-violet-700 shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-6 4h4"/>
                                </svg>
                            </div>
                            <span class="text-xs font-bold text-slate-800">Modul Materi</span>
                        </button>
                    </div>

                </div>

                <div class="relative">
                    <div class="absolute -inset-1 rounded-full bg-violet-500/20 blur-md transition-opacity duration-300" :class="{ 'opacity-0': open, 'opacity-100': !open }"></div>
                    <button type="button"
                            @click="open = !open"
                            class="relative w-14 h-14 bg-violet-600 hover:bg-violet-700 active:bg-violet-800 text-white rounded-full shadow-xl flex items-center justify-center transition-all duration-300 focus:outline-none cursor-pointer border-2 border-white"
                            :class="{ 'rotate-45 bg-slate-800 hover:bg-slate-900': open }">
                        <svg class="w-7 h-7 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                        </svg>
                    </button>
                </div>

            </div>
        </div>
    @endif
</div>