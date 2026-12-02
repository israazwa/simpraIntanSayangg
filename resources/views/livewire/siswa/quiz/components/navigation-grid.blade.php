<div class="bg-white p-4 sm:p-5 rounded-3xl border border-slate-200/70 shadow-2xs space-y-3.5" wire:poll.2s>
    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <span class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">Daftar Soal</span>
        <span class="text-[10px] bg-slate-100 text-slate-600 px-2.5 py-0.5 rounded-full font-bold">Total: {{ count($questions) }}</span>
    </div>

    <div class="grid grid-cols-5 sm:grid-cols-6 gap-2 max-h-72 overflow-y-auto p-1">
        @foreach($questions as $idx =>$q)
            @php 
                $isAnswered = isset($answers[$q->id]) &&$answers[$q->id] !== '';$isDoubt = $doubtful[$q->id] ?? false;
                $isActive = $currentIndex ===$idx;

                $bgClass = 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50';
                
                if ($isDoubt) {$bgClass = 'bg-amber-400 text-slate-900 border-amber-500 font-black';
                } elseif ($isAnswered) {$bgClass = 'bg-emerald-500 text-white border-emerald-600 font-bold';
                }

                if ($isActive) {$bgClass .= ' ring-2 ring-violet-600 ring-offset-1';
                }
            @endphp

            <button type="button" 
                    wire:click="selectQuestion({{ $idx }})"
                    wire:loading.attr="disabled"
                    wire:target="selectQuestion"
                    class="h-9 w-9 rounded-xl text-xs font-extrabold transition-all duration-150 cursor-pointer border flex items-center justify-center justify-self-center shadow-2xs disabled:opacity-60 disabled:cursor-wait {{ $bgClass }}">
                <span wire:loading.remove wire:target="selectQuestion({{ $idx }})">{{ $idx + 1 }}</span>
                <svg wire:loading wire:target="selectQuestion({{ $idx }})" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                </svg>
            </button>
        @endforeach
    </div>
</div>