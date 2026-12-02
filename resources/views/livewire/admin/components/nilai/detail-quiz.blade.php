<div class="space-y-6 relative">
    <div wire:loading.flex wire:target="gotoPage, previousPage, nextPage, search" class="absolute inset-0 bg-white/70 backdrop-blur-xs z-30 rounded-3xl flex items-center justify-center">
        <div class="px-5 py-3 bg-slate-900 text-white rounded-2xl shadow-xl flex items-center gap-3 text-xs font-bold animate-pulse">
            <svg class="w-4 h-4 animate-spin text-violet-400" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span>Memuat data...</span>
        </div>
    </div>

    <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-extrabold text-[#1E1B4B]">Hasil Kuis: {{ $quiz->title }}</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelas: {{ $quiz->class->name ?? '-' }} | KKM / Passing Score: <span class="font-bold text-violet-700">{{ $quiz->passing_score }}</span></p>
        </div>

        <div class="relative w-full sm:w-64">
            <input type="text" 
                   wire:model.live.debounce.800ms="search" 
                   placeholder="Cari nama atau email..." 
                   class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:bg-white focus:border-violet-600 focus:outline-none transition font-medium">
            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
    </div>

    @if (session()->has('success_update'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success_update') }}</span>
        </div>
    @endif

    <div class="space-y-4">
        @forelse($userGroups as $group)
            @php
                $user = $group['user'];
                $attempts = $group['attempts'];
            @endphp
            
            <div x-data="{ open: false }" class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden transition">
                <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        @if(!empty($user->avatar))
                            <img src="{{ asset('storage/' . $user->avatar) }}" 
                                 alt="{{ $user->name }}" 
                                 class="w-12 h-12 rounded-2xl object-cover shrink-0 border border-slate-200 shadow-2xs">
                        @else
                            <img src="{{ asset('default.png') }}" 
                                 alt="{{ $user->name }}" 
                                 class="w-12 h-12 rounded-2xl object-cover shrink-0 border border-slate-200 shadow-2xs">
                        @endif

                        <div>
                            <h3 class="text-sm font-extrabold text-[#1E1B4B]">{{ $user->name }}</h3>
                            <p class="text-xs text-slate-500 font-mono">{{ $user->email }}</p>
                            <span class="text-[10px] font-bold text-slate-400 block mt-1">Total Percobaan: {{ $group['total_attempts'] }}x</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 self-end sm:self-center">
                        <div class="text-right">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Nilai Tertinggi</span>
                            <span class="text-lg font-extrabold font-mono text-emerald-600">{{ $group['highest_score'] }}</span>
                        </div>

                        <button type="button" 
                                @click="open = !open" 
                                class="px-4 py-2.5 bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-700 font-bold text-xs rounded-2xl transition cursor-pointer flex items-center gap-2">
                            <span>Riwayat Jawaban</span>
                            <svg class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                    </div>
                </div>

                <div x-show="open" 
                    x-collapse 
                    x-cloak 
                    x-data="{ 
                        currentPage: 1, 
                        perPage: 3, 
                        totalItems: {{ $attempts->count() }},
                        isAnimating: false,
                        slideDirection: 'next',
                        get totalPages() { return Math.ceil(this.totalItems / this.perPage) || 1; },
                        changePage(newPage) {
                            if (newPage === this.currentPage || newPage < 1 || newPage > this.totalPages || this.isAnimating) return;
                            this.slideDirection = newPage > this.currentPage ? 'next' : 'prev';
                            this.isAnimating = true;
                            
                            const container = this.$refs.sliderContainer;
                            container.style.transition = 'all 200ms cubic-bezier(0.4, 0, 0.2, 1)';
                            container.style.opacity = '0';
                            container.style.transform = this.slideDirection === 'next' ? 'translateX(-20px)' : 'translateX(20px)';
                            
                            setTimeout(() => {
                                this.currentPage = newPage;
                                this.updateVisibility();
                                container.style.transition = 'none';
                                container.style.transform = this.slideDirection === 'next' ? 'translateX(20px)' : 'translateX(-20px)';
                                
                                setTimeout(() => {
                                    container.style.transition = 'all 250ms cubic-bezier(0, 0, 0.2, 1)';
                                    container.style.opacity = '1';
                                    container.style.transform = 'translateX(0)';
                                    setTimeout(() => { this.isAnimating = false; }, 250);
                                }, 20);
                            }, 200);
                        },
                        updateVisibility() {
                            let start = (this.currentPage - 1) * this.perPage;
                            let end = start + this.perPage;
                            Array.from($refs.attemptBody.children).forEach((row, index) => {
                                row.style.display = (index >= start && index < end) ? '' : 'none';
                            });
                        }
                    }"
                    x-init="updateVisibility()"
                    class="border-t border-slate-100 bg-slate-50/50 p-6 space-y-4 overflow-hidden">
                    
                    <div x-ref="sliderContainer" class="overflow-x-auto transition-all duration-200">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-slate-200/80 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
                                    <th class="pb-3">Keterangan Percobaan</th>
                                    <th class="pb-3">Waktu Selesai</th>
                                    <th class="pb-3">Nilai</th>
                                    <th class="pb-3">Status</th>
                                    <th class="pb-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody x-ref="attemptBody" class="divide-y divide-slate-200/60 text-xs font-medium text-slate-700">
                                @foreach($attempts as $att)
                                    @php
                                        $isHighest = $att->id === $group['highest_attempt_id'];
                                        $isLatest = $att->id === $group['latest_attempt_id'];
                                    @endphp
                                    <tr class="hover:bg-white/80 transition">
                                        <td class="py-3.5 whitespace-nowrap">
                                            <div class="flex items-center gap-1.5">
                                                <span class="font-bold text-slate-900">Attempt #{{ $att->id }}</span>
                                                @if($isHighest)
                                                    <span class="px-2 py-0.5 rounded-md text-[9px] font-extrabold bg-emerald-100 text-emerald-700 border border-emerald-200">TERTINGGI</span>
                                                @endif
                                                @if($isLatest)
                                                    <span class="px-2 py-0.5 rounded-md text-[9px] font-extrabold bg-violet-100 text-violet-700 border border-violet-200">TERBARU</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="py-3.5 font-mono text-slate-500 whitespace-nowrap">
                                            {{ $att->completed_at ? $att->completed_at->format('d M Y, H:i') : '-' }}
                                        </td>
                                        <td class="py-3.5 whitespace-nowrap font-mono font-bold text-sm text-violet-700">
                                            {{ $att->score }}
                                        </td>
                                        <td class="py-3.5 whitespace-nowrap">
                                            @if($att->is_passed)
                                                <span class="px-2.5 py-1 rounded-xl text-[10px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    LULUS
                                                </span>
                                            @else
                                                <span class="px-2.5 py-1 rounded-xl text-[10px] font-extrabold bg-rose-50 text-rose-700 border border-rose-200">
                                                    TIDAK LULUS
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 text-right whitespace-nowrap space-x-2">
                                            <button type="button" 
                                                    wire:click="openEditModal({{ $att->id }}, {{ $att->score }})" 
                                                    class="px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white font-bold text-[11px] rounded-xl transition cursor-pointer">
                                                Edit Nilai
                                            </button>
                                            <button type="button" 
                                                    wire:click="$parent.selectAttempt({{ $att->id }})" 
                                                    class="px-3 py-1.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-[11px] rounded-xl transition cursor-pointer">
                                                Review Jawaban
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if($attempts->count() > 5)
                        <div class="flex items-center justify-between pt-3 border-t border-slate-200/60 text-xs">
                            <span class="text-[11px] font-semibold text-slate-500">
                                Menampilkan <span class="font-bold text-slate-800" x-text="((currentPage - 1) * perPage) + 1"></span> - <span class="font-bold text-slate-800" x-text="Math.min(currentPage * perPage, totalItems)"></span> dari <span class="font-bold text-slate-800" x-text="totalItems"></span> percobaan
                            </span>

                            <div class="flex items-center gap-1.5">
                                <button type="button" 
                                        @click="changePage(currentPage - 1)" 
                                        :disabled="currentPage === 1 || isAnimating"
                                        class="px-2.5 py-1 bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 font-bold text-[11px] rounded-lg transition disabled:opacity-40 disabled:cursor-not-allowed">
                                    &larr; Prev
                                </button>

                                <template x-for="page in totalPages" :key="page">
                                    <button type="button" 
                                            @click="changePage(page)" 
                                            :disabled="isAnimating"
                                            :class="currentPage === page ? 'bg-violet-600 text-white border-violet-600' : 'bg-white hover:bg-slate-100 text-slate-700 border-slate-200'"
                                            class="w-7 h-7 flex items-center justify-center font-bold text-[11px] border rounded-lg transition"
                                            x-text="page">
                                    </button>
                                </template>

                                <button type="button" 
                                        @click="changePage(currentPage + 1)" 
                                        :disabled="currentPage === totalPages || isAnimating"
                                        class="px-2.5 py-1 bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 font-bold text-xs rounded-lg transition disabled:opacity-40 disabled:cursor-not-allowed">
                                    Next &rarr;
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="p-8 text-center text-slate-400 font-semibold text-xs bg-white rounded-3xl border border-slate-200/80">
                Belum ada peserta yang mengerjakan kuis ini.
            </div>
        @endforelse
    </div>

    @if($paginatedUsers->hasPages())
        <div class="pt-4 flex justify-center">
            {{ $paginatedUsers->links() }}
        </div>
    @endif

    @if($showEditModal)
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="fixed inset-0 bg-slate-950/50 backdrop-blur-xs transition-opacity" wire:click="closeEditModal"></div>

            <div class="min-h-screen px-4 flex items-center justify-center relative z-10 py-6">
                <div class="bg-white w-full max-w-md rounded-3xl border border-slate-200 shadow-2xl p-6 space-y-5">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h3 class="text-sm font-extrabold text-[#1E1B4B]">Edit Nilai Kuis</h3>
                        <button type="button" wire:click="closeEditModal" class="text-slate-400 hover:text-slate-600 transition cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <form wire:submit.prevent="updateScore" class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Skor Nilai Baru (0 - 100)</label>
                            <input type="number" 
                                   wire:model="newScore" 
                                   min="0" 
                                   max="100" 
                                   class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono font-bold text-slate-900 focus:bg-white focus:border-violet-600 focus:outline-none transition">
                            @error('newScore') <span class="text-[10px] text-rose-500 font-bold block mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="p-3.5 bg-violet-50/70 border border-violet-100 rounded-2xl text-xs space-y-1">
                            <span class="text-[10px] font-bold text-violet-800 uppercase tracking-wider block">Informasi Kelulusan KKM:</span>
                            <p class="text-slate-600 text-[11px] leading-relaxed">
                                Standard KKM Kuis ini adalah <strong class="text-violet-700 font-mono">{{ $quiz->passing_score }}</strong>. Status kelulusan akan otomatis diperbarui menjadi <strong class="text-emerald-600">LULUS</strong> jika skor &ge; {{ $quiz->passing_score }}.
                            </p>
                        </div>

                        <div class="pt-2 flex items-center justify-end gap-2">
                            <button type="button" 
                                    wire:click="closeEditModal" 
                                    class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition cursor-pointer">
                                Batal
                            </button>
                            <button type="submit" 
                                    class="px-5 py-2 bg-violet-600 hover:bg-violet-700 text-white font-bold text-xs rounded-xl shadow-xs transition cursor-pointer flex items-center gap-1.5">
                                <span wire:loading.remove wire:target="updateScore">Simpan Perubahan</span>
                                <span wire:loading wire:target="updateScore" class="flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                    <span>Menyimpan...</span>
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>