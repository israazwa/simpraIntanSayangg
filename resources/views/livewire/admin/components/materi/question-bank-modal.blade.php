<div x-data="{ open: @entangle('isOpen') }" x-show="open" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
    <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs transition-opacity" x-on:click="open = false"></div>
    
    <div class="min-h-screen px-4 flex items-center justify-center py-6">
        <div class="bg-white w-full max-w-4xl p-6 sm:p-8 rounded-3xl border border-slate-100 shadow-2xl relative z-10 space-y-6">
            
            <div class="flex items-start justify-between border-b border-slate-100 pb-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <h3 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight">
                            {{ $quiz?->title ?? 'Pengelolaan Evaluasi' }}
                        </h3>
                    </div>
                    <p class="text-xs text-slate-500">
                        Klik nomor soal untuk mengedit atau gunakan tombol hapus pada pojok kanan atas kartu soal.
                    </p>
                </div>
                
                <button type="button" 
                        x-on:click="open = false" 
                        class="p-2 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition duration-150 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            @if($alertMessage)
                <div class="p-3.5 rounded-2xl text-xs font-semibold flex items-center justify-between transition-all duration-200 {{ $alertType === 'success' ? 'bg-emerald-50 text-emerald-900 border border-emerald-200/80' : 'bg-rose-50 text-rose-900 border border-rose-200/80' }}">
                    <div class="flex items-center gap-2.5">
                        @if($alertType === 'success')
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        @else
                            <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        @endif
                        <span>{{ $alertMessage }}</span>
                    </div>
                    <button type="button" wire:click="$set('alertMessage', null)" class="p-1 text-slate-400 hover:text-slate-700">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                
                <div class="lg:col-span-4 bg-slate-50/70 p-4 rounded-2xl border border-slate-200/70 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-200/60 pb-3">
                        <div>
                            <span class="text-xs font-bold text-slate-900 block">Daftar Butir Soal</span>
                            <span class="text-[11px] text-slate-500">Tersedia {{ $quiz?->questions->count() ?? 0 }} item</span>
                        </div>
                        
                        <button type="button" 
                                wire:click="resetForm" 
                                wire:loading.attr="disabled"
                                wire:target="resetForm"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white hover:bg-violet-50 text-violet-700 border border-violet-200 font-bold text-[11px] shadow-2xs transition cursor-pointer disabled:opacity-50">
                            <svg wire:loading wire:target="resetForm" class="animate-spin w-3.5 h-3.5 text-violet-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <svg wire:loading.remove wire:target="resetForm" class="w-3.5 h-3.5 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            <span>Tambah Baru</span>
                        </button>
                    </div>

                    <div class="grid grid-cols-3 gap-3 max-h-80 overflow-y-auto pr-1">
                        @forelse($quiz?->questions ?? [] as $qIndex => $q)
                            <div class="relative group">
                                <button type="button" 
                                        wire:click="editQuestion({{ $q->id }})" 
                                        wire:loading.attr="disabled"
                                        wire:target="editQuestion({{ $q->id }})"
                                        class="w-full aspect-square rounded-2xl font-bold text-xs transition-all duration-200 flex flex-col items-center justify-center border cursor-pointer disabled:opacity-50 {{ $editingQuestionId === $q->id ? 'bg-indigo-600 text-white border-indigo-600 shadow-md ring-2 ring-indigo-200' : 'bg-white text-slate-700 border-slate-200 hover:border-indigo-300 hover:bg-indigo-50/50' }}">
                                    <span class="text-base font-black">{{ $qIndex + 1 }}</span>
                                    <span class="text-[9px] font-semibold opacity-75 uppercase">{{ $q->type === 'essay' ? 'Essay' : 'PG' }}</span>
                                </button>
                                
                                <button type="button" 
                                        wire:click="confirmDelete({{ $q->id }})" 
                                        class="absolute -top-1.5 -right-1.5 p-1 bg-white hover:bg-rose-50 text-rose-500 hover:text-rose-700 border border-rose-200 rounded-full shadow-xs transition cursor-pointer z-10"
                                        title="Hapus Butir Soal Ini">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        @empty
                            <div class="col-span-3 py-8 text-center space-y-2 bg-white rounded-2xl border border-dashed border-slate-200">
                                <svg class="w-6 h-6 text-slate-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h4m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <p class="text-xs font-semibold text-slate-400">Belum Ada Soal</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="lg:col-span-8 space-y-4">
                    @php $hasQuestions = $quiz && $quiz->questions->count() > 0; @endphp

                    <form wire:submit="saveQuestion" class="p-5 bg-slate-50/70 border border-slate-200/70 rounded-2xl space-y-4">
                        
                        <div class="flex items-center justify-between text-xs font-bold flex-wrap gap-2 border-b border-slate-200/60 pb-3">
                            <span class="text-slate-900 font-extrabold text-xs">
                                {{ $editingQuestionId ? "Pembaruan Butir Soal" : "Penyusunan Soal Baru" }}
                            </span>

                            <div class="flex items-center gap-3">
                                @if($editingQuestionId || $hasQuestions)
                                    <span class="px-2.5 py-1 bg-amber-50 text-amber-800 border border-amber-200/80 rounded-lg text-[10px] font-bold inline-flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                        <span>Format Terkunci: {{ $type === 'essay' ? 'Essay' : 'Pilihan Ganda' }}</span>
                                    </span>
                                @else
                                    <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                        <input type="radio" wire:model.live="type" value="multiple_choice" class="text-indigo-600 focus:ring-indigo-500" />
                                        <span>Pilihan Ganda</span>
                                    </label>
                                    <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                        <input type="radio" wire:model.live="type" value="essay" class="text-indigo-600 focus:ring-indigo-500" />
                                        <span>Essay</span>
                                    </label>
                                @endif
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1.5">Instruksi / Pertanyaan Soal <span class="text-rose-500">*</span></label>
                            <textarea wire:model="question_text" rows="3" placeholder="Tuliskan teks pertanyaan secara rinci..." class="w-full py-2.5 px-3.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-900 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none" required></textarea>
                            @error('question_text') <span class="text-[10px] font-bold text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        @if($type === 'essay')
                            <div class="p-4 bg-white border border-slate-200 rounded-xl space-y-3">
                                <div class="flex items-center justify-between gap-3">
                                    <div class="space-y-0.5">
                                        <span class="text-xs font-bold text-slate-900 flex items-center gap-1.5">
                                            <svg class="w-4 h-4 text-indigo-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                            Mode Referensi Penilaian AI
                                        </span>
                                        <p class="text-[11px] text-slate-500 leading-snug">
                                            Aktifkan untuk memasukkan kunci/kriteria acuan jawaban. Jika dinonaktifkan, AI akan menilai secara mandiri tanpa acuan khusus.
                                        </p>
                                    </div>

                                    <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                        <input type="checkbox" wire:model.live="has_ai_reference" class="sr-only peer">
                                        <div class="w-9 h-5 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-indigo-600"></div>
                                    </label>
                                </div>

                                @if($has_ai_reference)
                                    <div class="pt-2 space-y-3 border-t border-slate-100">
                                        <div>
                                            <label class="block text-xs font-bold text-slate-800 mb-1">
                                                Kunci Jawaban Referensi AI <span class="text-rose-500">*</span>
                                            </label>
                                            <textarea wire:model="correct_answer" rows="3" placeholder="Tuliskan kunci/contoh jawaban ideal dari Admin..." class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none" required></textarea>
                                            @error('correct_answer') <span class="text-[10px] font-bold text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                                        </div>

                                        <div>
                                            <label class="block text-xs font-bold text-slate-800 mb-1">
                                                Catatan Rubrik Penilaian AI <span class="text-slate-400 font-normal">(Opsional)</span>
                                            </label>
                                            <input type="text" wire:model="ai_evaluation_rubric" placeholder="Contoh: Harus menyebutkan kata kunci X, jangan potong nilai jika typos..." class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none" />
                                            @error('ai_evaluation_rubric') <span class="text-[10px] font-bold text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                @else
                                    <div class="p-2.5 bg-amber-50/70 border border-amber-200/60 rounded-lg text-[11px] text-amber-800 font-medium flex items-center gap-2">
                                        <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span>AI akan menganalisis dan memberi nilai pada jawaban essay siswa murni berdasarkan kecocokan terhadap pertanyaan yang Anda buat.</span>
                                    </div>
                                @endif
                            </div>
                        @endif

                        @if($type === 'multiple_choice')
                            <div class="space-y-3 pt-3 border-t border-slate-200/60">
                                <div class="flex items-center justify-between flex-wrap gap-1">
                                    <span class="text-xs font-bold text-slate-800">Opsi Jawaban & Kunci Kebenaran</span>
                                    <span class="text-[10px] text-slate-400 font-medium">Pilih penanda untuk menetapkan kunci jawaban</span>
                                </div>

                                <div class="space-y-2.5">
                                    @foreach($options as $index => $opt)
                                        @php $label = chr(65 + $index); @endphp
                                        <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 bg-white sm:bg-transparent p-2 sm:p-0 rounded-xl sm:rounded-none border sm:border-0 border-slate-200">
                                            <div class="flex items-center gap-2 shrink-0">
                                                <input type="radio" 
                                                       name="correct_option" 
                                                       wire:click="setCorrectOption({{ $index }})" 
                                                       @if(!empty($opt['is_correct'])) checked @endif 
                                                       class="w-4 h-4 text-emerald-600 focus:ring-emerald-500 cursor-pointer shrink-0" 
                                                       title="Tetapkan sebagai kunci jawaban benar" />
                                                
                                                <span class="w-4 text-xs font-black text-slate-500 text-center shrink-0">{{ $label }}.</span>
                                            </div>

                                            <input type="text" 
                                                   wire:model="options.{{ $index }}.text" 
                                                   placeholder="Teks opsi jawaban {{ $label }}..." 
                                                   class="flex-1 min-w-[160px] py-2 px-3.5 bg-white border {{ !empty($opt['is_correct']) ? 'border-emerald-400 ring-1 ring-emerald-300/60' : 'border-slate-200' }} rounded-xl text-xs text-slate-900 focus:outline-none" 
                                                   required />

                                            <div class="flex items-center gap-2 shrink-0 ml-auto sm:ml-0">
                                                @if(!empty($opt['is_correct']))
                                                    <span class="px-2.5 py-1 bg-emerald-50 text-emerald-800 border border-emerald-200 font-bold text-[10px] rounded-lg shrink-0 flex items-center gap-1 whitespace-nowrap">
                                                        <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                        <span>Kunci Jawaban</span>
                                                    </span>
                                                @endif

                                                @if(count($options) > 2)
                                                    <button type="button" 
                                                            wire:click="removeOption({{ $index }})" 
                                                            wire:loading.attr="disabled"
                                                            wire:target="removeOption({{ $index }})"
                                                            class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition cursor-pointer shrink-0 disabled:opacity-50"
                                                            title="Hapus Opsi Ini">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                        @error("options.{$index}.text") <span class="text-[10px] font-bold text-rose-500 block pl-10">{{ $message }}</span> @enderror
                                    @endforeach
                                </div>

                                @if(count($options) < 6)
                                    <div class="pt-1">
                                        <button type="button" 
                                                wire:click="addOption" 
                                                wire:loading.attr="disabled"
                                                wire:target="addOption"
                                                class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 font-bold text-xs shadow-2xs transition cursor-pointer disabled:opacity-50">
                                            <svg wire:loading wire:target="addOption" class="animate-spin w-3.5 h-3.5 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            <svg wire:loading.remove wire:target="addOption" class="w-3.5 h-3.5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                            <span>Tambah Opsi Jawaban</span>
                                        </button>
                                    </div>
                                @endif
                            </div>
                        @endif

                        <div class="flex items-center justify-between border-t border-slate-200/60 pt-3">
                            @if($editingQuestionId)
                                <div class="flex items-center gap-2">
                                    <button type="button" 
                                            wire:click="resetForm" 
                                            class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition cursor-pointer">
                                        Batalkan Perubahan
                                    </button>

                                    <button type="button" 
                                            wire:click="confirmDelete({{ $editingQuestionId }})" 
                                            class="inline-flex items-center gap-1 px-3 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-xs rounded-xl transition cursor-pointer"
                                            title="Hapus Soal Yang Sedang Diubah Ini">
                                        <svg class="w-3.5 h-3.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        <span>Hapus Soal Ini</span>
                                    </button>
                                </div>
                            @else
                                <div></div>
                            @endif

                            <button type="submit" 
                                    wire:loading.attr="disabled" 
                                    wire:target="saveQuestion"
                                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl shadow-md shadow-indigo-100 transition cursor-pointer disabled:opacity-75 disabled:cursor-wait">
                                <svg wire:loading wire:target="saveQuestion" class="animate-spin w-4 h-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <svg wire:loading.remove wire:target="saveQuestion" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span wire:loading.remove wire:target="saveQuestion">{{ $editingQuestionId ? 'Simpan Perubahan' : 'Simpan Butir Soal' }}</span>
                                <span wire:loading wire:target="saveQuestion">Menyimpan...</span>
                            </button>
                        </div>
                    </form>
                </div>

            </div>

            <div class="flex justify-end border-t border-slate-100 pt-3">
                <button type="button" 
                        x-on:click="open = false" 
                        class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition cursor-pointer">
                    Selesai
                </button>
            </div>

        </div>
    </div>

    <div x-data="{ 
            openDelete: @entangle('isDeleteConfirmOpen'),
            isDragging: false,
            startX: 0,
            currentX: 0,
            dragPercent: 0,
            isConfirmed: false,
            
            resetSlider() {
                this.isDragging = false;
                this.startX = 0;
                this.currentX = 0;
                this.dragPercent = 0;
                this.isConfirmed = false;
            },
            
            startDrag(e) {
                if (this.isConfirmed) return;
                this.isDragging = true;
                this.startX = e.type.includes('touch') ? e.touches[0].clientX : e.clientX;
            },
            
            onDrag(e) {
                if (!this.isDragging || this.isConfirmed) return;
                const clientX = e.type.includes('touch') ? e.touches[0].clientX : e.clientX;
                const maxDrag = this.$refs.sliderTrack.clientWidth - this.$refs.sliderThumb.clientWidth - 8;
                let deltaX = clientX - this.startX;
                
                if (deltaX < 0) deltaX = 0;
                if (deltaX > maxDrag) deltaX = maxDrag;
                
                this.currentX = deltaX;
                this.dragPercent = Math.round((deltaX / maxDrag) * 100);
                
                if (this.dragPercent >= 95) {
                    this.isConfirmed = true;
                    this.currentX = maxDrag;
                    this.dragPercent = 100;
                    this.isDragging = false;
                    $wire.executeDelete();
                }
            },
            
            stopDrag() {
                if (this.isConfirmed) return;
                this.isDragging = false;
                if (this.dragPercent < 95) {
                    this.currentX = 0;
                    this.dragPercent = 0;
                }
            }
         }" 
         x-init="$watch('openDelete', value => { if (value) resetSlider(); })"
         x-show="openDelete" 
         class="fixed inset-0 z-[100] overflow-y-auto" 
         x-cloak>
        
        <div class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs z-[100]" x-on:click="openDelete = false; resetSlider();"></div>
        
        <div class="min-h-screen px-4 flex items-center justify-center relative z-[101]">
            <div class="bg-white w-full max-w-sm p-6 rounded-3xl border border-slate-100 shadow-2xl relative text-center space-y-5">
                
                <div class="w-13 h-13 text-rose-600 rounded-2xl flex items-center justify-center mx-auto shadow-xs">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                    </svg>
                </div>

                <div class="space-y-1">
                    <h4 class="text-base font-extrabold text-slate-900">Konfirmasi Hapus Soal</h4>
                    <p class="text-xs text-slate-500">
                        Geser tombol di bawah ke ujung kanan untuk mengonfirmasi penghapusan butir soal ini.
                    </p>
                </div>

                <div x-ref="sliderTrack" 
                     @mousemove.window="onDrag($event)"
                     @mouseup.window="stopDrag()"
                     @touchmove.window="onDrag($event)"
                     @touchend.window="stopDrag()"
                     class="relative w-full h-14 bg-slate-100 rounded-2xl p-1 flex items-center justify-between select-none overflow-hidden border border-slate-200/80">
                    
                    <div class="absolute left-0 top-0 bottom-0 bg-gradient-to-r from-rose-500 to-rose-600 transition-all duration-75 rounded-2xl"
                         :style="`width: calc(${currentX}px + 48px)`"></div>

                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none px-4">
                        <span class="text-xs font-bold transition-opacity duration-200 flex items-center gap-1.5"
                              :class="dragPercent > 40 ? 'text-white/90' : 'text-slate-400'">
                            <span x-show="!isConfirmed">Geser ke kanan untuk hapus</span>
                            <span x-show="isConfirmed" class="flex items-center gap-2 text-white font-extrabold">
                                <svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Menghapus Soal...
                            </span>
                            <svg x-show="!isConfirmed" class="w-4 h-4 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 5l7 7-7 7M5 5l7 7-7 7"/>
                            </svg>
                        </span>
                    </div>

                    <div x-ref="sliderThumb"
                         @mousedown="startDrag($event)"
                         @touchstart="startDrag($event)"
                         class="relative z-10 w-12 h-12 bg-white rounded-xl shadow-md flex items-center justify-center cursor-grab active:cursor-grabbing border border-slate-200/70 transition-transform duration-75 shrink-0"
                         :class="{ 'transition-all duration-300 ease-out': !isDragging }"
                         :style="`transform: translateX(${currentX}px)`">
                        <svg class="w-5 h-5 transition-colors duration-200" 
                             :class="dragPercent > 50 ? 'text-rose-600' : 'text-slate-500'" 
                             fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                        </svg>
                    </div>
                </div>

                <div class="pt-1">
                    <button type="button" 
                            x-on:click="openDelete = false; resetSlider();" 
                            class="w-full py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition cursor-pointer">
                        Batal
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>