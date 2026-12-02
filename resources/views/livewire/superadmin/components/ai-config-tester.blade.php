<div>
    @if($showTester)
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs transition-opacity" wire:click="closeTester"></div>

            <div class="min-h-screen px-4 flex items-center justify-center relative z-10 py-6">
                <div class="bg-white w-full max-w-2xl h-[620px] rounded-2xl border border-slate-200 shadow-xl flex flex-col overflow-hidden font-sans">
                    
                    <div class="px-6 py-4 bg-white border-b border-slate-100 flex items-center justify-between shrink-0">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Uji Coba Respon Model</h3>
                            <p class="text-[11px] text-slate-500">
                                Model: <span class="font-semibold text-violet-700">{{ $activeConfig->name ?? 'Belum Ada' }}</span> 
                                ({{ $activeConfig->model_name ?? '-' }})
                            </p>
                        </div>

                        <div class="flex items-center gap-2">
                            <button type="button" 
                                    wire:click="clearChat" 
                                    class="px-3 py-1.5 text-slate-600 hover:text-slate-900 font-semibold text-xs transition cursor-pointer">
                                Bersihkan
                            </button>
                            <button type="button" 
                                    wire:click="closeTester" 
                                    class="text-slate-400 hover:text-slate-600 transition cursor-pointer p-1">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </div>

                    @if(!$activeConfig)
                        <div class="flex-1 flex items-center justify-center p-6 text-center text-slate-500 text-xs bg-slate-50">
                            Tidak ada konfigurasi AI yang sedang aktif. Silakan aktifkan salah satu model di tabel.
                        </div>
                    @else
                        <div x-data 
                             x-init="$watch('$wire.chatHistory', () => { $nextTick(() => { $el.scrollTop = $el.scrollHeight; }) })"
                             class="flex-1 p-6 overflow-y-auto space-y-4 bg-slate-50/50">
                            
                            @if(!empty($activeConfig->parameters['system_instruction']))
                                <div class="p-3.5 rounded-xl bg-violet-50/70 border border-violet-100 text-xs">
                                    <span class="font-bold text-violet-900 block mb-0.5">Instruksi Sistem Aktif:</span>
                                    <p class="text-violet-800 text-[11px] leading-relaxed">
                                        {{ $activeConfig->parameters['system_instruction'] }}
                                    </p>
                                </div>
                            @endif

                            @forelse($chatHistory as $msg)
                                <div class="flex flex-col {{ $msg['role'] === 'user' ? 'items-end' : 'items-start' }}">
                                    <div class="max-w-[85%] p-3.5 rounded-xl text-xs leading-relaxed {{ 
                                        $msg['role'] === 'user' 
                                            ? 'bg-violet-600 text-white font-medium shadow-xs rounded-br-none' 
                                            : ($msg['role'] === 'error' 
                                                ? 'bg-rose-50 border border-rose-200 text-rose-700 rounded-bl-none font-mono text-[11px]' 
                                                : 'bg-white border border-slate-200 text-slate-800 shadow-xs rounded-bl-none') 
                                    }}">
                                        {{ $msg['content'] }}
                                    </div>
                                    
                                    <div class="flex items-center gap-2 text-[10px] text-slate-400 mt-1 px-1">
                                        <span>{{ $msg['role'] === 'user' ? 'Anda' : 'Respon AI' }}</span>
                                        <span>•</span>
                                        <span>{{ $msg['time'] }}</span>
                                        @if(isset($msg['response_time']))
                                            <span>•</span>
                                            <span class="font-mono text-violet-700 font-semibold">{{ $msg['response_time'] }}s</span>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="h-full flex flex-col items-center justify-center text-slate-400 text-xs space-y-1 py-16">
                                    <p class="font-medium text-slate-600">Tes Kompatibilitas AI</p>
                                    <p class="text-[11px] text-slate-400 text-center max-w-xs">Kirim pesan di bawah untuk memastikan kunci API dan aturan batas topik berfungsi.</p>
                                </div>
                            @endforelse

                            <div wire:loading wire:target="sendMessage" class="flex flex-col items-start">
                                <div class="bg-white border border-slate-200 px-4 py-3 rounded-xl rounded-bl-none shadow-xs text-xs text-slate-600 flex items-center gap-2">
                                    <svg class="w-4 h-4 animate-spin text-violet-600 shrink-0" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                    <span>Menunggu balasan dari provider...</span>
                                </div>
                            </div>

                        </div>

                        <div class="p-4 bg-white border-t border-slate-100 shrink-0">
                            <form wire:submit.prevent="sendMessage" class="flex gap-2">
                                <input type="text" 
                                       wire:model="userPrompt" 
                                       placeholder="Tulis pesan uji coba di sini..." 
                                       class="flex-1 px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 placeholder-slate-400 focus:bg-white focus:border-violet-600 focus:outline-none transition font-medium"
                                       wire:loading.attr="disabled">
                                <button type="submit" 
                                        wire:loading.attr="disabled"
                                        class="px-5 py-2.5 bg-violet-600 hover:bg-violet-700 active:bg-violet-800 text-white font-bold text-xs rounded-xl shadow-xs transition cursor-pointer flex items-center gap-1.5 shrink-0 disabled:opacity-50">
                                    <span wire:loading.remove wire:target="sendMessage">Kirim</span>
                                    <span wire:loading wire:target="sendMessage">Memproses...</span>
                                </button>
                            </form>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    @endif
</div>