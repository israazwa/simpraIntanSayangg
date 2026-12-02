<div x-data="{ 
        isScanning: false,
        html5QrCode: null,
        initScanner() {
            this.isScanning = true;
            this.$nextTick(() => {
                if (!this.html5QrCode) {
                    this.html5QrCode = new Html5Qrcode('qr-reader');
                }
                this.html5QrCode.start(
                    { facingMode: 'environment' },
                    { fps: 15, qrbox: { width: 220, height: 220 } },
                    (decodedText) => {
                        $wire.dispatch('qrCodeScanned', { code: decodedText });
                        this.stopScanner();
                    },
                    (errorMessage) => {}
                ).catch((err) => {
                    this.isScanning = false;
                });
            });
        },
        stopScanner() {
            if (this.html5QrCode && this.isScanning) {
                this.html5QrCode.stop().then(() => {
                    this.isScanning = false;
                }).catch(() => {
                    this.isScanning = false;
                });
            } else {
                this.isScanning = false;
            }
        }
     }" 
     class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-5  font-sans">
    
    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM14.625 3.75c-.621 0-1.125.504-1.125 1.125v4.5c0 .621.504 1.125 1.125 1.125h4.5c.621 0 1.125-.504 1.125-1.125v-4.5c0-.621-.504-1.125-1.125-1.125h-4.5zM15 15h.008v.008H15V15zm0 3h.008v.008H15V18zm3-3h.008v.008H18V15zm0 3h.008v.008H18V18zm-3-6h.008v.008H15V12zm6 0h.008v.008H21V12zm-3 3h.008v.008H18V15z"/></svg>
            </div>
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Scan QR Penilaian Praktik</h3>
                <p class="text-xs mx-3 text-slate-500">Scan QR Code mahasiswa untuk membuka form penilaian praktik secara otomatis.</p>
            </div>
        </div>

        <template x-if="!isScanning">
            <button type="button" @click="initScanner()" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl shadow-md transition flex items-center gap-2 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z"/></svg>
                <span>Mulai Pemindaian QR</span>
            </button>
        </template>
        <template x-if="isScanning">
            <button type="button" @click="stopScanner()" class="px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl shadow-md transition flex items-center gap-2 cursor-pointer">
                <span>Hentikan Kamera</span>
            </button>
        </template>
    </div>

    @if($scanSuccess)
        <div class="p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold rounded-2xl flex items-center justify-between">
            <span>{{ $scanSuccess }}</span>
            <button type="button" wire:click="resetScan" class="text-emerald-600 hover:text-emerald-900 text-xs font-bold">&times;</button>
        </div>
    @endif

    @if($scanError)
        <div class="p-3.5 bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold rounded-2xl flex items-center justify-between">
            <span>{{ $scanError }}</span>
            <button type="button" wire:click="resetScan" class="text-rose-600 hover:text-rose-900 text-xs font-bold">&times;</button>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-5">
            <div x-show="isScanning" x-cloak class="p-4 bg-slate-900 rounded-2xl text-center space-y-3 overflow-hidden shadow-inner">
                <p class="text-xs text-slate-300 font-medium">Arahkan Kode QR Mahasiswa ke Kotak Pemindai</p>
                <div id="qr-reader" class="w-full max-w-sm mx-auto overflow-hidden rounded-xl border-2 border-indigo-500/50"></div>
            </div>

            <div x-show="!isScanning" class="p-8 bg-slate-50 border-2 border-dashed border-slate-200 rounded-2xl text-center space-y-3">
                <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mx-auto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z"/></svg>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-slate-700">Pemindai QR Siap</h4>
                    <p class="text-[11px] text-slate-400 max-w-xs mx-auto mt-0.5">Klik tombol "Mulai Pemindaian QR" untuk memindai QR Code mahasiswa.</p>
                </div>
            </div>
        </div>

        <div class="lg:col-span-7">
            @if($scannedStudent)
                <form wire:submit.prevent="saveStudentEvaluation" class="p-5 bg-white border border-slate-200/80 rounded-2xl space-y-3.5 shadow-sm">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <img src="{{ !empty($scannedStudent->avatar) && file_exists(public_path('storage/' . $scannedStudent->avatar)) ? asset('storage/' . $scannedStudent->avatar) : asset('images/default.png') }}" alt="{{ $scannedStudent->name }}" class="w-10 h-10 rounded-xl object-cover border border-slate-200">
                            <div>
                                <h4 class="text-sm font-extrabold text-slate-900">{{ $scannedStudent->name }}</h4>
                                <p class="text-xs text-indigo-600 font-mono font-semibold">{{ $scannedStudent->nim ?: $scannedStudent->email }}</p>
                            </div>
                        </div>
                        <button type="button" wire:click="resetScan" class="px-3 py-1 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-lg transition">Batal / Reset</button>
                    </div>

                    <input type="hidden" wire:model="student_id">

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Judul Praktikum / Evaluasi</label>
                        <input type="text" wire:model="title" placeholder="Contoh: Praktikum Anatomi Otak 3D" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-900 focus:bg-white focus:border-violet-600 focus:outline-none transition">
                        @error('title') <span class="text-[10px] text-rose-500 font-bold block mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nilai Praktik (0 - 100)</label>
                        <input type="number" wire:model="score" min="0" max="100" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono font-bold text-slate-900 focus:bg-white focus:border-violet-600 focus:outline-none transition">
                        @error('score') <span class="text-[10px] text-rose-500 font-bold block mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-emerald-700 mb-1">Kelebihan Mahasiswa</label>
                            <textarea wire:model="strengths" rows="2" placeholder="Point plus demonstrasi..." class="w-full p-2.5 bg-emerald-50/50 border border-emerald-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:border-emerald-600 focus:outline-none transition"></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-rose-700 mb-1">Kekurangan / Area Evaluasi</label>
                            <textarea wire:model="weaknesses" rows="2" placeholder="Hal yang perlu diperbaiki..." class="w-full p-2.5 bg-rose-50/50 border border-rose-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:border-rose-600 focus:outline-none transition"></textarea>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Saran / Catatan Dosen</label>
                        <textarea wire:model="feedback" rows="2" placeholder="Masukan untuk mahasiswa..." class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:border-violet-600 focus:outline-none transition"></textarea>
                    </div>

                    <div class="pt-2 flex items-center justify-end gap-2">
                        <button type="button" wire:click="resetScan" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition cursor-pointer">Batal</button>
                        <button type="submit" wire:loading.attr="disabled" class="px-5 py-2 bg-violet-600 hover:bg-violet-700 disabled:opacity-60 text-white font-bold text-xs rounded-xl shadow-xs transition cursor-pointer flex items-center gap-2">
                            <span wire:loading.remove wire:target="saveStudentEvaluation">Simpan Penilaian</span>
                            <span wire:loading wire:target="saveStudentEvaluation" class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                <span>Menyimpan...</span>
                            </span>
                        </button>
                    </div>
                </form>
            @else
                <div class="h-full min-h-[220px] border-2 border-dashed border-slate-200 rounded-2xl flex flex-col items-center justify-center p-6 text-center text-slate-400 space-y-2">
                    <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                    </div>
                    <span class="text-xs font-bold text-slate-600">Belum Ada QR Pindai</span>
                    <p class="text-[11px] text-slate-400 max-w-xs">Pindai QR Code mahasiswa untuk membuka form input penilaian praktik.</p>
                </div>
            @endif
        </div>
    </div>
</div>