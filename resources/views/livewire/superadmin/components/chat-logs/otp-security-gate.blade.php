<div class="py-12 px-4 min-h-dvh flex items-center justify-center">
    <div class="w-full max-w-lg  rounded-3xl shadow-xs overflow-hidden">
        <div class="px-6 py-5 border-b border-simpra-line bg-indigo-50/50 flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-2xl bg-indigo-100 border border-indigo-200 flex items-center justify-center shrink-0 text-indigo-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                </svg>
            </div>
            <div class="min-w-0 p-2">
                <span class="block text-[10px] font-black uppercase tracking-wider text-indigo-700">
                    Keamanan Akses Log
                </span>
                <h2 class="text-base font-black text-simpra-navy leading-snug">
                    Konfirmasi Akses Riwayat Chat AI
                </h2>
            </div>
        </div>

        <div class="p-6 space-y-4">
            @if($statusMessage !== '')
                <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 font-medium leading-relaxed flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ $statusMessage }}</span>
                </div>
            @endif

            @if($errorMessage !== '')
                <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-700 font-semibold leading-relaxed flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                    </svg>
                    <span>{{ $errorMessage }}</span>
                </div>
            @endif

            <p class="text-xs text-slate-600 leading-relaxed">
                Karena riwayat percakapan memuat catatan belajar mahasiswa, silakan kirim kode 6 digit ke email Superadmin terlebih dahulu sebelum membuka halaman ini.
            </p>

            @if(!$codeSent)
                <div class="pt-1">
                    <button type="button"
                            wire:click="sendOtpToAllSuperadmins"
                            wire:loading.attr="disabled"
                            wire:target="sendOtpToAllSuperadmins"
                            style="background-color: #4F46E5; color: #ffffff;"
                            class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-5 rounded-xl text-xs font-extrabold shadow-xs hover:opacity-95 transition active:scale-95 cursor-pointer disabled:opacity-60">
                        <svg wire:loading.remove wire:target="sendOtpToAllSuperadmins" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                        </svg>
                        <svg wire:loading wire:target="sendOtpToAllSuperadmins" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                        </svg>
                        <span wire:loading.remove wire:target="sendOtpToAllSuperadmins">Kirim Kode ke Email Superadmin</span>
                        <span wire:loading wire:target="sendOtpToAllSuperadmins">Mengirim kode...</span>
                    </button>
                </div>
            @else
                <form wire:submit="verifyOtp" class="space-y-4 pt-1">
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
                               class="w-full py-3 px-4 bg-white border-2 border-slate-200 rounded-2xl text-center font-mono text-xl font-black tracking-[0.45em] text-slate-900 placeholder:text-slate-300 focus:border-indigo-600 focus:outline-none transition" />
                    </div>

                    <div class="flex flex-col sm:flex-row items-center gap-2.5 pt-1">
                        <button type="submit"
                                wire:loading.attr="disabled"
                                wire:target="verifyOtp"
                                style="background-color: #4F46E5; color: #ffffff;"
                                class="w-full sm:flex-1 inline-flex items-center justify-center gap-2 py-2.5 px-5 rounded-xl text-xs font-extrabold shadow-xs hover:opacity-95 transition active:scale-95 cursor-pointer disabled:opacity-60">
                            <svg wire:loading wire:target="verifyOtp" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                            </svg>
                            <span wire:loading.remove wire:target="verifyOtp">Buka Riwayat Chat</span>
                            <span wire:loading wire:target="verifyOtp">Memeriksa...</span>
                        </button>

                        <button type="button"
                                wire:click="sendOtpToAllSuperadmins"
                                wire:loading.attr="disabled"
                                wire:target="sendOtpToAllSuperadmins"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 py-2.5 px-4 rounded-xl border-2 border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 transition active:scale-95 cursor-pointer disabled:opacity-60">
                            <span wire:loading.remove wire:target="sendOtpToAllSuperadmins">Kirim Ulang</span>
                            <span wire:loading wire:target="sendOtpToAllSuperadmins">Mengirim...</span>
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</div>