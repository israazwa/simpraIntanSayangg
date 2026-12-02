<div>
    <!-- MODAL CONTAINER -->
    <div x-data="{ 
            open: $wire.entangle('isOpen'),
            timer: 10,
            interval: null,

            startTimer() {
                this.timer = 10;
                clearInterval(this.interval);
                this.interval = setInterval(() => {
                    if (!this.open) {
                        clearInterval(this.interval);
                        return;
                    }
                    if (this.timer > 1) {
                        this.timer--;
                    } else {
                        this.resetAndGenerate();
                    }
                }, 1000);
            },

            resetAndGenerate() {
                this.timer = 10;
                $wire.generateChallengeCode(); // Regenerate kode & reset inputan di PHP
            }
        }"
        x-init="$watch('open', value => { if (value) startTimer(); else clearInterval(interval); })"
        x-show="open" 
        x-cloak
        class="fixed inset-0 z-50 overflow-y-auto">
        
        <!-- BACKDROP OVERLAY -->
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" 
             x-on:click="$wire.closeModal()"></div>

        <!-- DIALOG BOX CONTAINER -->
        <div class="min-h-screen px-4 flex items-center justify-center py-6">
            <div class="bg-white w-full max-w-md p-6 rounded-3xl border border-slate-100 shadow-2xl relative z-10 space-y-5 transform transition-all">
                
                <!-- HEADER MODAL -->
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-black text-slate-900">Konfirmasi Keluar Kelas</h3>
                            <p class="text-[11px] text-slate-400">Verifikasi keamanan pengeluaran mahasiswa</p>
                        </div>
                    </div>
                    <button type="button" 
                            x-on:click="$wire.closeModal()" 
                            class="w-8 h-8 rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-400 hover:text-slate-700 flex items-center justify-center transition cursor-pointer">
                        ✕
                    </button>
                </div>

                <!-- DESKRIPSI & PERINGATAN -->
                <div class="space-y-4">
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Anda akan mengeluarkan mahasiswa <strong class="text-slate-900 font-extrabold underline decoration-rose-300 underline-offset-2">{{ $mahasiswaName }}</strong> dari kelas aktif saat ini.
                    </p>

                    <!-- CARD DISPLAY KODE KONTROL 10 DETIK -->
                    <div class="p-4 bg-slate-900 text-white rounded-2xl space-y-3 relative overflow-hidden shadow-inner border border-slate-800">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Kode Verifikasi Baru</span>
                            <div class="flex items-center gap-1 bg-slate-800 px-2 py-0.5 rounded-full border border-slate-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-ping"></span>
                                <span class="text-[10px] font-mono text-slate-300">Refresh <strong x-text="timer" class="text-amber-400">10</strong>s</span>
                            </div>
                        </div>
                        
                        <!-- DISPLAY KODE UNIK -->
                        <div class="text-3xl font-black font-mono tracking-widest text-amber-400 text-center py-1 bg-slate-950/60 rounded-xl border border-slate-800/80 select-all">
                            {{ $challengeCode }}
                        </div>

                        <div class="flex items-center justify-between text-[10px] text-slate-400 pt-0.5">
                            <span class="text-slate-400">Input otomatis di-reset tiap kode berganti</span>
                            <button type="button" 
                                    x-on:click="resetAndGenerate()" 
                                    class="text-amber-400 hover:underline font-bold cursor-pointer">
                                ↺ Acak Kode Sekarang
                            </button>
                        </div>
                    </div>

                    <!-- INPUT USER KODE -->
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-800">
                            Masukkan Kode Konfirmasi <span class="text-rose-500">*</span>
                        </label>
                        <input wire:model.live="userInputCode" 
                               type="text" 
                               maxlength="5"
                               placeholder="Ketik 5 karakter kode di atas..." 
                               class="w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-center text-sm font-mono font-extrabold text-slate-900 tracking-widest uppercase focus:bg-white focus:border-rose-500 focus:outline-none transition shadow-2xs" 
                               required />
                        @error('userInputCode') 
                            <span class="text-[10px] text-rose-500 font-bold block mt-1 text-center">{{ $message }}</span> 
                        @enderror
                    </div>
                </div>

                <!-- FOOTER TOMBOL AKSI -->
                <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-3">
                    <button type="button" 
                            x-on:click="$wire.closeModal()" 
                            class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition cursor-pointer">
                        Batal
                    </button>
                    <button type="button" 
                            wire:click="processDelete" 
                            wire:loading.attr="disabled" 
                            class="px-5 py-2.5 bg-rose-600 hover:bg-rose-700 active:scale-95 text-white font-bold text-xs rounded-xl shadow-md transition-all cursor-pointer flex items-center gap-1.5">
                        <svg wire:loading wire:target="processDelete" class="animate-spin -ml-1 mr-1 h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Konfirmasi Keluarkan</span>
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>