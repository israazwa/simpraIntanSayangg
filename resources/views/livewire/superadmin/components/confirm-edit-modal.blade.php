<div x-data="{ 
        open: @entangle('isOpen'),
        timer: 15,
        interval: null,
        startTimer() {
            this.timer = 15;
            clearInterval(this.interval);
            this.interval = setInterval(() => {
                if (!this.open) return;
                if (this.timer > 1) {
                    this.timer--;
                } else {
                    this.timer = 15;
                    $wire.generateNewCode();
                }
            }, 1000);
        }
     }"
     x-effect="if (open) { startTimer(); } else { clearInterval(interval); }"
     x-show="open"
     @keydown.escape.window="if (open) $wire.closeModal()"
     class="fixed inset-0 z-[60] overflow-y-auto"
     x-cloak>

    <div class="fixed inset-0 bg-simpra-navy/50 backdrop-blur-xs" wire:click="closeModal"></div>

    <div class="min-h-screen px-4 flex items-center justify-center">
        <div class="bg-simpra-card w-full max-w-md p-6 rounded-3xl border border-simpra-line shadow-2xl relative z-10 space-y-4">

            <!-- Header -->
            <div class="flex items-start justify-between gap-3 border-b border-simpra-line pb-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-simpra-navy">Konfirmasi Perubahan Data</h3>
                        <p class="text-[11px] text-simpra-muted">Verifikasi keamanan sebelum menyimpan edit</p>
                    </div>
                </div>

                <span class="text-[10px] font-extrabold text-amber-700 bg-amber-100 border border-amber-200 px-2.5 py-1 rounded-lg shrink-0">
                    Refresh: <span x-text="timer">15</span>d
                </span>
            </div>

            <!-- Keterangan Item -->
            <div class="p-3 bg-simpra-bg rounded-xl border border-simpra-border space-y-1">
                <span class="block text-[10px] font-extrabold uppercase tracking-wider text-simpra-muted">Target Perubahan</span>
                <p class="text-xs font-bold text-simpra-navy">{{ $entityTitle }}</p>
            </div>

            <!-- Input Kode -->
            <form wire:submit="confirmAndApply" class="space-y-3">
                <p class="text-[11px] text-simpra-muted leading-relaxed">
                    Masukkan 4 karakter kode verifikasi acak di bawah ini untuk mengonfirmasi perubahan data:
                </p>

                <div class="flex items-center gap-2.5">
                    <div class="px-4 py-2 bg-amber-100/90 text-amber-900 font-mono font-black tracking-widest text-base rounded-xl border border-amber-300 select-none shrink-0 shadow-2xs">
                        {{ $verificationCode }}
                    </div>

                    <input wire:model="userVerificationInput"
                           type="text"
                           maxlength="4"
                           autocomplete="off"
                           placeholder="Ketik kode..."
                           class="w-full py-2 px-3 bg-white border border-simpra-border rounded-xl text-xs font-mono font-extrabold uppercase tracking-widest text-simpra-navy focus:outline-none focus:border-simpra-purple" />
                </div>

                @error('userVerificationInput')
                    <span class="text-[10px] font-bold text-rose-600 block">{{ $message }}</span>
                @enderror

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-simpra-line">
                    <button type="button"
                            wire:click="closeModal"
                            wire:loading.attr="disabled"
                            wire:target="closeModal,confirmAndApply"
                            class="inline-flex items-center gap-1.5 px-4 py-2 bg-simpra-bg hover:bg-simpra-line text-simpra-navy font-bold text-xs rounded-xl transition cursor-pointer disabled:opacity-50">
                        <svg wire:loading wire:target="closeModal" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                        </svg>
                        <span>Batal</span>
                    </button>

                    <button type="submit"
                            wire:loading.attr="disabled"
                            wire:target="confirmAndApply"
                            class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs rounded-xl shadow-xs transition cursor-pointer disabled:opacity-60 disabled:cursor-wait">
                        <svg wire:loading.remove wire:target="confirmAndApply" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                        <svg wire:loading wire:target="confirmAndApply" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                        </svg>
                        <span wire:loading.remove wire:target="confirmAndApply">Konfirmasi & Simpan</span>
                        <span wire:loading wire:target="confirmAndApply">Menyimpan...</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>