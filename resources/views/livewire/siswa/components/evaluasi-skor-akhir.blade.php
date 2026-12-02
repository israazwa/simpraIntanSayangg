<div x-data="{ 
        timer: 30,
        interval: null,
        qrInstance: null,
        renderQr(payload) {
            this.$nextTick(() => {
                const container = this.$refs.qrCanvas;
                if (!container || !payload) return;
                container.innerHTML = '';
                new QRCode(container, {
                    text: payload,
                    width: 192,
                    height: 192,
                    colorDark: '#0f172a',
                    colorLight: '#ffffff',
                    correctLevel: QRCode.CorrectLevel.H
                });
            });
        },
        startTimer() {
            this.timer = 30;
            clearInterval(this.interval);
            this.interval = setInterval(() => {
                if (this.timer > 1) {
                    this.timer--;
                } else {
                    $wire.generateQrPayload();
                    this.timer = 30;
                }
            }, 1000);
        },
        stopTimer() {
            clearInterval(this.interval);
        }
     }"
     x-effect="if ($wire.showQrModal && $wire.qrPayload) { renderQr($wire.qrPayload); }"
     class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs h-full flex flex-col justify-between space-y-4">
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <div class="flex items-center justify-between">
        <div class="space-y-1">
            <span class="text-xs font-bold text-slate-400 block">Skor Akhir</span>
            <div class="flex items-baseline gap-1">
                <span class="text-5xl font-black text-[#6366F1] tracking-tight font-mono">{{ $skor }}</span>
                <span class="text-lg font-bold text-slate-400 font-mono">/100</span>
            </div>
            <span class="text-xs font-extrabold {{ $skor >= 75 ? 'text-emerald-500' : 'text-amber-500' }} block pt-0.5">
                {{ $predikat }}
            </span>
        </div>

        <div class="w-16 h-16 flex items-center justify-center text-[#EC4899]/70 shrink-0">
            <svg class="w-16 h-16 fill-current" viewBox="0 0 24 24">
                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
            </svg>
        </div>
    </div>

    <div>
        <button type="button" 
                wire:click="openQrModal" 
                @click="startTimer()"
                class="w-full py-2.5 bg-violet-50 hover:bg-violet-100 border border-violet-200/80 text-violet-700 font-extrabold text-xs rounded-2xl transition cursor-pointer flex items-center justify-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
            </svg>
            <span>Tampilkan QR Evaluasi</span>
        </button>
    </div>

    @if($showQrModal)
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs transition-opacity" 
                 wire:click="closeQrModal" 
                 @click="stopTimer()"></div>

            <div class="min-h-screen px-4 flex items-center justify-center relative z-10 py-6">
                <div class="bg-white w-full max-w-sm rounded-3xl border border-slate-200 shadow-2xl p-6 text-center space-y-5">
                    
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h3 class="text-sm font-extrabold text-[#1E1B4B]">QR Evaluasi Mahasiswa</h3>
                        <button type="button" 
                                wire:click="closeQrModal" 
                                @click="stopTimer()"
                                class="text-slate-400 hover:text-slate-600 transition cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <p class="text-xs text-slate-500 leading-relaxed">
                        Tunjukkan QR Code ini kepada Dosen/Penguji untuk memindai data dan langsung menginput nilai praktik Anda.
                    </p>

                    <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-2xl inline-block shadow-inner">
                        <div class="relative bg-white p-2.5 rounded-xl border border-slate-100 shadow-2xs flex items-center justify-center" style="width: 212px; height: 212px;">
                            @if($qrImage)
                                <img src="{{ $qrImage }}" alt="QR Code Evaluasi" style="width: 192px; height: 192px; display: block;">
                                @if(str_starts_with($qrImage, 'data:image/svg+xml'))
                                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                        <div class="bg-white rounded-sm  flex items-center justify-center" style="width: 44px; height: 44px;">
                                            <img src="{{ asset('logo.png') }}" alt="Logo" style="width: 100%; height: 100%; object-fit: contain;">
                                        </div>
                                    </div>
                                @endif
                            @endif
                        </div>

                        <div class="mt-3 flex items-center justify-center gap-1.5 text-[11px] font-bold text-violet-700 bg-violet-100/80 py-1 px-3 rounded-full">
                            <svg class="w-3.5 h-3.5 animate-spin text-violet-600" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <span>Memperbarui dalam <strong x-text="timer" class="font-mono text-xs">30</strong>s</span>
                        </div>
                    </div>

                    <div class="pt-1">
                        <button type="button" 
                                wire:click="closeQrModal" 
                                @click="stopTimer()"
                                class="w-full py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition cursor-pointer">
                            Tutup
                        </button>
                    </div>

                </div>
            </div>
        </div>
    @endif
</div>