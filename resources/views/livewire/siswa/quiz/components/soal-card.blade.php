<div class="bg-white p-4 sm:p-7 rounded-2xl sm:rounded-3xl border border-slate-200/70 shadow-2xs space-y-4">
    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <span class="w-8 h-8 rounded-xl bg-violet-600 text-white font-black text-xs flex items-center justify-center shadow-2xs">
            {{ $index + 1 }}
        </span>
        <span wire:loading wire:target="selectOption, userAnswer" class="text-[11px] font-bold text-violet-600 flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
            </svg>
            <span>Menyimpan jawaban...</span>
        </span>
    </div>

    <div class="text-xs sm:text-sm font-semibold text-slate-800 leading-relaxed space-y-2">
        {!! nl2br(e($question?->question_text ?? 'Memuat soal...')) !!}
    </div>

    <div class="pt-1">
        @if($question)
            @if($question->type === 'essay')
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700">Lembar Jawaban Essay:</label>
                    <textarea wire:model.live.debounce.500ms="userAnswer" 
                              rows="4" 
                              placeholder="Tuliskan jawaban lengkap Anda di sini..." 
                              class="w-full p-3.5 bg-slate-50/50 border border-slate-200 rounded-xl sm:rounded-2xl text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-violet-600 focus:ring-2 focus:ring-violet-500/20 focus:outline-none transition leading-relaxed"></textarea>
                </div>
            @else
                <div class="space-y-2.5">
                    @forelse(($question->options ?? collect()) as $optIndex => $option)
                        @php 
                            $label = chr(65 + $optIndex); 
                            $isSelected = (int)$userAnswer === (int)$option->id;
                        @endphp
                        <button type="button" 
                                wire:click="selectOption({{ $option->id }})"
                                wire:loading.attr="disabled"
                                wire:target="selectOption"
                                wire:key="opt-{{ $option->id }}"
                                class="w-full p-3 sm:p-4 rounded-xl sm:rounded-2xl border text-left transition flex items-center gap-3 cursor-pointer disabled:opacity-70 disabled:cursor-wait {{ $isSelected ? 'bg-violet-50/80 border-violet-500 ring-2 ring-violet-500/20 text-violet-950 font-bold shadow-2xs' : 'bg-slate-50/50 border-slate-200/80 hover:bg-slate-100/80 text-slate-700' }}">
                            <span class="w-7 h-7 rounded-lg text-xs font-black flex items-center justify-center shrink-0 {{ $isSelected ? 'bg-violet-600 text-white' : 'bg-white text-slate-600 border border-slate-200' }}">
                                <span wire:loading.remove wire:target="selectOption({{ $option->id }})">{{ $label }}</span>
                                <svg wire:loading wire:target="selectOption({{ $option->id }})" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                                </svg>
                            </span>
                            <span class="text-xs sm:text-sm leading-normal break-words flex-1">{{ $option->option_text }}</span>
                        </button>
                    @empty
                        <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl text-center">
                            <p class="text-xs text-amber-800 font-medium">Belum ada opsi jawaban yang ditambahkan untuk soal ini.</p>
                        </div>
                    @endforelse
                </div>
            @endif
        @else
            <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl text-center">
                <p class="text-xs text-slate-500">Memuat data pertanyaan...</p>
            </div>
        @endif
    </div>
</div>