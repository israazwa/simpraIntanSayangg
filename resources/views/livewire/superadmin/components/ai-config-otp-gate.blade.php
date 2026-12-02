<div class="py-12 px-4 min-h-dvh flex items-center justify-center font-sans">
    <div x-data="{ 
            cooldown: @entangle('cooldown'),
            init() {
                setInterval(() => {
                    if (this.cooldown > 0) {
                        this.cooldown--;
                    }
                }, 1000);
            }
         }" 
         class="w-full max-w-lg">
        
        <!-- Header sejajar kiri dengan garis pemisah tipis -->
        <div class="px-6 py-5 border-b border-slate-200/80 flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-2xl bg-indigo-100/80 border border-indigo-200/80 flex items-center justify-center shrink-0 text-indigo-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                </svg>
            </div>
            <div class="min-w-0">
                <span class="block text-[10px] font-black uppercase tracking-wider text-indigo-600">
                    KEAMANAN AKSES CONFIG
                </span>
                <h2 class="text-base font-black text-slate-900 leading-snug">
                    Konfirmasi Akses Config AI
                </h2>
            </div>
        </div>

        <div class="p-6 space-y-5">
            <!-- Session Alert Success -->
            @if (session()->has('otp_sent'))
                <div class="p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs font-semibold flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('otp_sent') }}</span>
                </div>
            @endif

            <!-- Alert Error -->
            @if($otpError)
                <div class="p-3.5 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl text-xs font-semibold flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                    </svg>
                    <span>{{ $otpError }}</span>
                </div>
            @endif

            <p class="text-xs text-slate-600 leading-relaxed">
                Karena config ini memuat data sensitif, silakan kirim kode 6 digit ke email Superadmin terlebih dahulu sebelum membuka halaman ini.
            </p>

            <!-- 1. Tombol Manual Kirim OTP ke Email Superadmin -->
            @if(!$hasSentOtp)
                <div class="pt-1">
                    <button type="button" 
                            wire:click="triggerSendOtp" 
                            wire:loading.attr="disabled"
                            wire:target="triggerSendOtp"
                            :disabled="cooldown > 0"
                            style="background-color: #4F46E5; color: #ffffff;"
                            class="w-full py-3 px-5 rounded-xl font-extrabold text-xs shadow-xs hover:opacity-95 transition active:scale-95 cursor-pointer flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                        <span wire:loading.remove wire:target="triggerSendOtp" class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                            </svg>
                            <template x-if="cooldown > 0">
                                <span>Tunggu <span x-text="cooldown"></span>s untuk Kirim Kode</span>
                            </template>
                            <template x-if="cooldown <= 0">
                                <span>Kirim Kode ke Email Superadmin</span>
                            </template>
                        </span>
                        <span wire:loading wire:target="triggerSendOtp" class="flex items-center gap-2">
                            <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                            </svg>
                            <span>Mengirimkan Email...</span>
                        </span>
                    </button>
                </div>
            @else
                <!-- 2. Form Input Kode OTP 6 Digit setelah email terkirim -->
                <form wire:submit.prevent="verifyOtp" class="space-y-4 pt-1">
                    <div>
                        <label class="block text-xs font-extrabold text-slate-800 mb-1.5">
                            Kode 6 Digit dari Email
                        </label>
                        <input type="text" 
                               wire:model="otpInput" 
                               inputmode="numeric"
                               maxlength="6" 
                               autofocus
                               autocomplete="one-time-code"
                               placeholder="••••••" 
                               class="w-full text-center text-xl font-mono tracking-[0.45em] py-3 px-4 bg-white border-2 border-slate-200 rounded-2xl focus:border-indigo-600 focus:outline-none transition font-black text-slate-900 placeholder:text-slate-300">
                        @error('otpInput') 
                            <span class="text-[11px] text-rose-600 font-bold block mt-1.5">{{ $message }}</span> 
                        @enderror
                    </div>

                    <div class="flex flex-col sm:flex-row items-center gap-2.5 pt-1">
                        <button type="submit" 
                                wire:loading.attr="disabled"
                                wire:target="verifyOtp"
                                style="background-color: #4F46E5; color: #ffffff;"
                                class="w-full sm:flex-1 py-2.5 px-5 rounded-xl font-extrabold text-xs shadow-xs hover:opacity-95 transition active:scale-95 cursor-pointer inline-flex items-center justify-center gap-2 disabled:opacity-60">
                            <svg wire:loading wire:target="verifyOtp" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                            </svg>
                            <span wire:loading.remove wire:target="verifyOtp">Buka Config</span>
                            <span wire:loading wire:target="verifyOtp">Memeriksa...</span>
                        </button>

                        <button type="button" 
                                wire:click="triggerSendOtp" 
                                wire:loading.attr="disabled"
                                wire:target="triggerSendOtp"
                                :disabled="cooldown > 0"
                                class="w-full sm:w-auto py-2.5 px-4 rounded-xl border-2 border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 transition active:scale-95 cursor-pointer inline-flex items-center justify-center gap-1.5 disabled:opacity-50 disabled:cursor-not-allowed">
                            <span wire:loading.remove wire:target="triggerSendOtp">
                                <template x-if="cooldown > 0">
                                    <span>Kirim Ulang (<span x-text="cooldown"></span>s)</span>
                                </template>
                                <template x-if="cooldown <= 0">
                                    <span>Kirim Ulang</span>
                                </template>
                            </span>
                            <span wire:loading wire:target="triggerSendOtp">Mengirim...</span>
                        </button>
                    </div>
                </form>
            @endif
        </div>

    </div>
</div>