<div x-data="{ 
        tab: 'quiz',
        get indicatorStyle() {
            return this.tab === 'quiz' 
                ? 'left: 0.375rem; width: calc(50% - 0.375rem);' 
                : 'left: calc(50%); width: calc(50% - 0.375rem);';
        }
     }" 
     class="space-y-4 font-sans">
    
    <div class="relative flex items-center p-1.5 bg-slate-200/80 rounded-2xl w-72 border border-slate-300/60 shadow-inner">
        <div class="absolute top-1.5 bottom-1.5 bg-violet-600 rounded-xl shadow-md transition-all duration-300 ease-out"
             :style="indicatorStyle"></div>

        <button type="button" 
                @click="tab = 'quiz'" 
                :class="tab === 'quiz' ? 'text-white' : 'text-slate-600 hover:text-slate-900'"
                class="relative z-10 w-1/2 py-2.5 rounded-xl text-xs font-extrabold transition-colors duration-200 cursor-pointer flex items-center justify-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <span>Kuis Online</span>
        </button>

        <button type="button" 
                @click="tab = 'praktik'" 
                :class="tab === 'praktik' ? 'text-white' : 'text-slate-600 hover:text-slate-900'"
                class="relative z-10 w-1/2 py-2.5 rounded-xl text-xs font-extrabold transition-colors duration-200 cursor-pointer flex items-center justify-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            <span>Praktik Manual</span>
        </button>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs overflow-hidden relative">
        
        <div x-show="tab === 'quiz'"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="opacity-0 -translate-x-4"
             x-transition:enter-end="opacity-100 translate-x-0"
             x-transition:leave="transition ease-in duration-150 transform"
             x-transition:leave-start="opacity-100 translate-x-0"
             x-transition:leave-end="opacity-0 -translate-x-4">
            
            <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-extrabold text-[#1E1B4B]">Daftar Kuis Active</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Pilih kuis di bawah untuk melihat rekapitulasi nilai pengguna.</p>
                </div>

                <div class="relative w-full sm:w-64">
                    <input type="text" 
                           wire:model.live.debounce.300ms="search" 
                           placeholder="Cari kuis atau kelas..." 
                           class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:bg-white focus:border-violet-600 focus:outline-none transition font-medium">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
                            <th class="px-6 py-4">Judul Kuis</th>
                            <th class="px-6 py-4">Kelas</th>
                            <th class="px-6 py-4">Tipe</th>
                            <th class="px-6 py-4">Jumlah Soal</th>
                            <th class="px-6 py-4">Jumlah Peserta</th>
                            <th class="px-6 py-4">Rata-Rata Nilai</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                        @forelse($quizzes as $quiz)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="px-6 py-4 font-bold text-slate-900 whitespace-nowrap">{{ $quiz->title }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-slate-600">
                                    {{ $quiz->class->name ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-xl text-[10px] font-bold bg-violet-50 text-violet-700 border border-violet-200/60 uppercase">
                                        {{ $quiz->type ?? 'General' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-mono text-slate-600 whitespace-nowrap">{{ $quiz->questions_count }} Soal</td>
                                <td class="px-6 py-4 font-mono text-slate-600 whitespace-nowrap">{{ $quiz->attempts_count }} Percobaan</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-bold font-mono text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200/50">
                                        {{ number_format($quiz->attempts_avg_score ?? 0, 1) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <button type="button" 
                                            wire:click="$parent.selectQuiz({{ $quiz->id }})" 
                                            class="px-3.5 py-1.5 bg-violet-600 hover:bg-violet-700 text-white font-bold text-[11px] rounded-xl shadow-xs transition cursor-pointer">
                                        Lihat Rekap Nilai
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-slate-400 font-semibold text-xs">
                                    Belum ada kuis yang tersedia.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-100">
                {{ $quizzes->links() }}
            </div>
        </div>

        <div x-show="tab === 'praktik'" 
             x-cloak 
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="opacity-0 translate-x-4"
             x-transition:enter-end="opacity-100 translate-x-0"
             x-transition:leave="transition ease-in duration-150 transform"
             x-transition:leave-start="opacity-100 translate-x-0"
             x-transition:leave-end="opacity-0 translate-x-4"
             class="p-6">
            <livewire:admin.components.nilai.penilaian-praktik />
        </div>

    </div>
</div>