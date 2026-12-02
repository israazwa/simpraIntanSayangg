<div class="space-y-6 font-sans pb-24 sm:pb-28" 
     x-data="{
        toast: {
            show: false,
            message: '',
            type: 'success'
        },
        triggerToast(msg, type = 'success') {
            this.toast.message = msg;
            this.toast.type = type;
            this.toast.show = true;
            setTimeout(() => { this.toast.show = false; }, 3000);
        }
     }">
    
    <div x-show="toast.show" 
         x-transition:enter="transition ease-out duration-300 transform"
         x-transition:enter-start="opacity-0 translate-y-2 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200 transform"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-2 scale-95"
         class="fixed bottom-6 left-6 z-50 flex items-center gap-2.5 px-4 py-3 rounded-2xl shadow-xl text-xs font-bold border"
         :class="toast.type === 'success' ? 'bg-emerald-900 text-emerald-100 border-emerald-700' : 'bg-rose-900 text-rose-100 border-rose-700'"
         x-cloak>
        <template x-if="toast.type === 'success'">
            <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
        </template>
        <template x-if="toast.type === 'error'">
            <svg class="w-4 h-4 text-rose-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </template>
        <span x-text="toast.message"></span>
    </div>

    <div class="flex items-center justify-between px-2 py-1">
        <div>
            <h3 class="text-base font-extrabold text-slate-800 flex items-center gap-2">
                <span>Urutan Alur Pembelajaran Siswa</span>
            </h3>
            <p class="text-xs text-slate-400">Klik dan tahan ikon <strong class="text-slate-600">:::</strong> lalu seret ke atas/bawah untuk mengubah urutan materi.</p>
        </div>
        <span class="px-3 py-1 bg-slate-100 text-slate-600 font-bold text-xs rounded-full border border-slate-200 shadow-2xs">
            Total: {{ $layouts->count() }} Item
        </span>
    </div>

    <div x-data="{
            initSortable() {
                if (typeof Sortable === 'undefined') return;
                
                new Sortable(this.$refs.sortableContainer, {
                    handle: '.drag-handle',
                    animation: 200,
                    ghostClass: 'bg-violet-50/80',
                    chosenClass: 'scale-[1.01]',
                    dragClass: 'shadow-2xl',
                    onEnd: (evt) => {
                        let orderedIds = Array.from(this.$refs.sortableContainer.children)
                            .map(el => el.getAttribute('data-id'))
                            .filter(id => id !== null);
                        
                        $wire.updateOrder(orderedIds)
                            .then(() => {
                                triggerToast('Urutan alur materi berhasil diperbarui!', 'success');
                            })
                            .catch((err) => {
                                console.error('Gagal memperbarui urutan:', err);
                                triggerToast('Gagal mengubah urutan. Silakan coba lagi!', 'error');
                            });
                    }
                });
            }
         }"
         x-init="initSortable()"
         x-ref="sortableContainer"
         class="space-y-3">
         
        @forelse($layouts as $index => $item)
            @php 
                $itemData = $item->learnable; 
                $isMaterial = $item->learnable_type === 'App\Models\Material';
                
                if ($isMaterial) {
                    $mediaType = $itemData->media_type ?? 'none';
                    if ($mediaType === 'none' && !empty($itemData->file_path)) {
                        if (filter_var($itemData->file_path, FILTER_VALIDATE_URL) || str_contains($itemData->file_path, 'youtube') || str_contains($itemData->file_path, 'youtu.be')) {
                            $mediaType = 'youtube';
                        } else {
                            $ext = strtolower(pathinfo($itemData->file_path, PATHINFO_EXTENSION));
                            $mediaType = in_array($ext, ['jpg','jpeg','png','webp']) ? 'image' : ($ext === 'pdf' ? 'pdf' : 'none');
                        }
                    }
                    $type = $mediaType;
                } else {
                    $type = $itemData->type ?? 'quiz';
                }
            @endphp

            <div data-id="{{ $item->id }}" 
                 wire:key="layout-item-{{ $item->id }}"
                 class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-100 shadow-2xs hover:border-violet-300 transition flex flex-col sm:flex-row sm:items-center justify-between gap-4 group">
                
                <div class="flex items-center gap-3.5 min-w-0">
                    
                    <div class="drag-handle p-2 bg-slate-50 group-hover:bg-violet-100/70 text-slate-400 group-hover:text-violet-700 rounded-xl cursor-grab active:cursor-grabbing transition shrink-0 border border-slate-200/60"
                         title="Klik & Tahan Untuk Menggeser Urutan">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 8h16M4 16h16"/>
                        </svg>
                    </div>

                    <div class="w-8 h-8 rounded-xl bg-slate-100 text-slate-700 font-black text-xs flex items-center justify-center shrink-0 border border-slate-200/60">
                        {{ $index + 1 }}
                    </div>

                    <div class="space-y-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            
                            @if($type === 'pdf')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200/80">
                                    <svg class="w-3.5 h-3.5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                    PDF Modul
                                </span>
                            @elseif($type === 'image')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    Gambar
                                </span>
                            @elseif($type === 'youtube')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg text-[11px] font-bold bg-red-50 text-red-700 border border-red-200/80">
                                    <svg class="w-3.5 h-3.5 text-red-600" fill="currentColor" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                                    Video YouTube
                                </span>
                            @elseif($type === 'none' && $isMaterial)
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg text-[11px] font-bold bg-sky-50 text-sky-700 border border-sky-200/80">
                                    <svg class="w-3.5 h-3.5 text-sky-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    Teks Pembelajaran
                                </span>
                            @elseif($type === 'pretest')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200/80">
                                    <svg class="w-3.5 h-3.5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                    Pre-Test
                                </span>
                            @elseif($type === 'posttest')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg text-[11px] font-bold bg-teal-50 text-teal-700 border border-teal-200/80">
                                    <svg class="w-3.5 h-3.5 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                    Post-Test
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg text-[11px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200/80">
                                    <svg class="w-3.5 h-3.5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                    Kuis Latihan
                                </span>
                            @endif

                            <h4 class="text-sm font-bold text-slate-900 truncate max-w-xs sm:max-w-md">{{ $itemData->title ?? 'Tanpa Judul' }}</h4>
                        </div>
                        <p class="text-xs text-slate-400 line-clamp-1">{{ $itemData->description ?? 'Tidak ada deskripsi singkat.' }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-1.5 shrink-0 self-end sm:self-center">
                    
                    @if(!$isMaterial)
                        <button type="button" 
                                x-data 
                                x-on:click="$dispatch('open-question-modal', { quizId: {{ $itemData->id }} })"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-indigo-50 text-indigo-700 border border-indigo-200/80 hover:bg-indigo-600 hover:text-white font-bold text-xs transition cursor-pointer shadow-2xs active:scale-95"
                                title="Kelola / Buat Soal Kuis">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                            <span>Kelola Soal</span>
                        </button>
                    @endif

                    <button type="button" 
                            x-data 
                            x-on:click="$dispatch('{{ $isMaterial ? 'open-material-modal' : 'open-quiz-modal' }}', { id: {{ $itemData->id }} })"
                            class="p-2.5 rounded-xl text-violet-600 bg-violet-50 hover:bg-violet-600 hover:text-white transition cursor-pointer border border-violet-100 active:scale-95 flex items-center justify-center" 
                            title="Edit Data Item">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/>
                        </svg>
                    </button>

                    <button type="button" 
                            wire:click="confirmDelete({{ $item->id }})"
                            wire:loading.attr="disabled"
                            wire:target="confirmDelete({{ $item->id }})"
                            class="p-2.5 rounded-xl text-rose-600 bg-rose-50 hover:bg-rose-600 hover:text-white transition cursor-pointer border border-rose-100 active:scale-95 flex items-center justify-center disabled:opacity-50 disabled:cursor-wait" 
                            title="Hapus Item Ini">
                        <span wire:loading.remove wire:target="confirmDelete({{ $item->id }})">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                            </svg>
                        </span>
                        <span wire:loading wire:target="confirmDelete({{ $item->id }})">
                            <svg class="animate-spin w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </span>
                    </button>
                </div>

            </div>
        @empty
            <div class="bg-white p-12 rounded-2xl border border-slate-100 text-center space-y-2">
                <svg class="w-12 h-12 text-slate-300 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                <p class="text-xs font-bold text-slate-500">Belum ada alur materi atau kuis pada kelas ini.</p>
                <p class="text-[11px] text-slate-400">Klik tombol di bagian atas untuk menambahkan materi atau kuis baru.</p>
            </div>
        @endforelse
    </div>

    <div x-data="{ 
            open: @entangle('isDeleteOpen'),
            code: @entangle('verificationCode'),
            userInput: @entangle('userVerificationInput'),
            timeLeft: 10,
            timerInterval: null,
            
            startCountdown() {
                this.timeLeft = 10;
                clearInterval(this.timerInterval);
                this.timerInterval = setInterval(() => {
                    if (this.timeLeft > 1) {
                        this.timeLeft--;
                    } else {
                        this.timeLeft = 10;
                        $wire.generateNewVerificationCode();
                    }
                }, 1000);
            },
            
            stopCountdown() {
                clearInterval(this.timerInterval);
                this.timeLeft = 10;
            }
         }" 
         x-effect="if (open) { startCountdown(); } else { stopCountdown(); }"
         x-show="open" 
         class="fixed inset-0 z-50 overflow-y-auto" 
         x-cloak>
        
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs" x-on:click="open = false"></div>

        <div class="min-h-screen px-4 flex items-center justify-center py-6">
            <div class="bg-white w-full max-w-md p-6 rounded-3xl border border-slate-100 shadow-2xl relative z-10 space-y-4">
                
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-2">
                        <span class="w-7 h-7 rounded-lg bg-rose-100 text-rose-600 flex items-center justify-center font-bold text-xs">!</span>
                        <span class="text-slate-900 font-extrabold text-sm">Konfirmasi Hapus Item</span>
                    </div>
                    <button type="button" x-on:click="open = false" class="text-slate-400 hover:text-slate-800">✕</button>
                </div>

                <div class="space-y-3">
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Anda akan menghapus item <span class="font-bold text-rose-600">{{ $deletingTitle }}</span> dari alur pembelajaran.
                    </p>
                    
                    <div class="p-3.5 bg-rose-50/80 border border-rose-200/80 rounded-2xl space-y-2.5">
                        <div class="flex items-center justify-between text-[11px] font-bold text-rose-900">
                            <span>Kode Verifikasi Hapus:</span>
                            <span class="text-[10px] text-rose-600 font-bold bg-rose-100/80 px-2 py-0.5 rounded-md flex items-center gap-1">
                                <svg class="w-3 h-3 animate-spin text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Ganti dlm <strong x-text="timeLeft">10</strong>s
                            </span>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="px-3.5 py-1.5 bg-rose-200/80 text-rose-900 font-mono font-black text-base rounded-xl border border-rose-300/80 select-none tracking-widest shrink-0 min-w-[70px] text-center">
                                {{ $verificationCode ?: '....' }}
                            </div>
                            <input wire:model.live="userVerificationInput" 
                                   type="text" 
                                   maxlength="4" 
                                   placeholder="Ketik 4 kode..." 
                                   class="w-full py-1.5 px-3 bg-white border border-rose-300 rounded-xl text-xs font-mono font-bold uppercase focus:outline-none focus:ring-2 focus:ring-rose-500/20" />
                        </div>

                        <div class="w-full bg-rose-200/60 rounded-full h-1 overflow-hidden">
                            <div class="bg-rose-600 h-full transition-all duration-1000 ease-linear"
                                 :style="`width: ${(timeLeft / 10) * 100}%`"></div>
                        </div>

                        @error('userVerificationInput') 
                            <span class="text-[10px] font-bold text-rose-600 block mt-1">{{ $message }}</span> 
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" x-on:click="open = false" class="px-4 py-2 bg-slate-100 text-slate-700 font-bold text-xs rounded-xl hover:bg-slate-200 cursor-pointer">Batal</button>
                    
                    <button type="button" 
                            wire:click="deleteItem" 
                            wire:loading.attr="disabled"
                            wire:target="deleteItem"
                            :disabled="!userInput || userInput.trim().toUpperCase() !== (code ? code.trim().toUpperCase() : '')"
                            :class="(userInput && userInput.trim().toUpperCase() === (code ? code.trim().toUpperCase() : '')) ? 'bg-rose-600 hover:bg-rose-700 text-white cursor-pointer shadow-xs' : 'bg-slate-200 text-slate-400 cursor-not-allowed opacity-60'"
                            class="px-4 py-2 font-bold text-xs rounded-xl transition-all flex items-center gap-2">
                        <span wire:loading.remove wire:target="deleteItem">Hapus Permanen</span>
                        <span wire:loading wire:target="deleteItem" class="flex items-center gap-2">
                            <svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>Menghapus...</span>
                        </span>
                    </button>
                </div>

            </div>
        </div>
    </div>

</div>