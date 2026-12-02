<div x-data="{ 
        html5QrCode: null,
        cameras: [],
        selectedCameraId: '',
        errorMessage: '',
        isScanning: false,

        async startScanner() {
            this.errorMessage = '';
            this.isScanning = false;
            
            // Tunggu DOM elemen #qr-reader benar-benar siap
            await this.$nextTick();

            if (typeof Html5Qrcode === 'undefined') {
                this.errorMessage = 'Pustaka Html5Qrcode belum terisi. Periksa koneksi internet Anda.';
                return;
            }

            try {
                // Minta izin kamera & ambil daftar kamera laptop/HP
                this.cameras = await Html5Qrcode.getCameras();

                if (this.cameras.length === 0) {
                    this.errorMessage = 'Tidak ada perangkat kamera yang terdeteksi di laptop/HP Anda.';
                    return;
                }

                // Pilih kamera default (kamera belakang atau kamera laptop pertama)
                this.selectedCameraId = this.cameras[this.cameras.length - 1].id;

                if (!this.html5QrCode) {
                    this.html5QrCode = new Html5Qrcode('qr-reader');
                }

                await this.runCamera();

            } catch (err) {
                console.error('Camera Access Error:', err);
                this.errorMessage = 'Izin akses kamera ditolak oleh browser. Silakan izinkan akses kamera pada ikon gembok/kamera di address bar browser Anda.';
            }
        },

        async runCamera() {
            if (!this.html5QrCode || !this.selectedCameraId) return;

            try {
                if (this.isScanning) {
                    await this.html5QrCode.stop();
                    this.isScanning = false;
                }

                await this.html5QrCode.start(
                    this.selectedCameraId,
                    {
                        fps: 10,
                        qrbox: { width: 220, height: 220 }
                    },
                    (decodedText) => {
                        $wire.handleScannedQr(decodedText);
                        this.stopScanner();
                    },
                    (errorMessage) => {
                        // Ignore frame parse error
                    }
                );
                this.isScanning = true;
            } catch (err) {
                console.error('Failed to start camera stream:', err);
                this.errorMessage = 'Gagal membuka aliran video kamera.';
            }
        },

        async stopScanner() {
            if (this.html5QrCode && this.isScanning) {
                try {
                    await this.html5QrCode.stop();
                } catch (e) {
                    console.error('Error stopping scanner', e);
                }
                this.isScanning = false;
            }
        }
     }" 
     class="space-y-4 font-sans">

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="text-sm font-extrabold text-[#1E1B4B]">Rekap Evaluasi Praktik Manual (Luring)</h3>
            <p class="text-xs text-slate-500 mt-0.5">Penilaian langsung oleh dosen penguji untuk demonstrasi/praktikum mahasiswa.</p>
        </div>

        <div class="flex items-center gap-2">
            <!-- Search Input -->
            <div class="relative w-full sm:w-56">
                <input type="text" 
                       wire:model.live.debounce.300ms="search" 
                       placeholder="Cari mahasiswa / judul..." 
                       class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:bg-white focus:border-violet-600 focus:outline-none transition font-medium">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>

            <!-- Tombol Kamera Scanner QR -->
            <button type="button" 
                    @click="$wire.set('showScannerModal', true); startScanner();" 
                    class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-xs transition cursor-pointer flex items-center gap-1.5 shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                <span>Scan QR Mahasiswa</span>
            </button>

            <!-- Tombol Input Manual -->
            <button type="button" 
                    wire:click="openModal" 
                    class="px-4 py-2 bg-violet-600 hover:bg-violet-700 text-white font-bold text-xs rounded-xl shadow-xs transition cursor-pointer flex items-center gap-1.5 shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Input Nilai Praktik</span>
            </button>
        </div>
    </div>
    
    <!-- Flash Messages -->
    @if (session()->has('message_praktik'))
        <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('message_praktik') }}</span>
        </div>
    @endif

    @if (session()->has('error_praktik'))
        <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold flex items-center gap-2">
            <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            <span>{{ session('error_praktik') }}</span>
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
                    <th class="px-6 py-4">Mahasiswa</th>
                    <th class="px-6 py-4">Judul Praktik</th>
                    <th class="px-6 py-4">Nilai Praktik</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Penilai</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                @forelse($evaluations as $eval)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                @if(!empty($eval->student->avatar))
                                    <img src="{{ asset('storage/' . $eval->student->avatar) }}" class="w-8 h-8 rounded-xl object-cover shrink-0 border border-slate-200">
                                @else
                                    <img src="{{ asset('default.png') }}" class="w-8 h-8 rounded-xl object-cover shrink-0 border border-slate-200">
                                @endif
                                <div>
                                    <span class="font-bold text-slate-900 block">{{ $eval->student->name ?? '-' }}</span>
                                    <span class="text-[10px] text-slate-400 font-mono">{{ $eval->student->email ?? '-' }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 font-bold text-slate-800 whitespace-nowrap">{{ $eval->title }}</td>
                        <td class="px-6 py-4 font-mono font-bold text-sm text-violet-700 whitespace-nowrap">{{ $eval->score }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($eval->is_passed)
                                <span class="px-2.5 py-1 rounded-xl text-[10px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">LULUS</span>
                            @else
                                <span class="px-2.5 py-1 rounded-xl text-[10px] font-extrabold bg-rose-50 text-rose-700 border border-rose-200">TIDAK LULUS</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-slate-500 font-mono text-[11px]">{{ $eval->dosen->name ?? 'Dosen' }}</td>
                        <td class="px-6 py-4 text-right whitespace-nowrap space-x-1">
                            <button type="button" wire:click="openModal({{ $eval->id }})" class="px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white font-bold text-[11px] rounded-xl transition cursor-pointer">Edit</button>
                            <button type="button" wire:click="deleteEvaluation({{ $eval->id }})" wire:confirm="Hapus data penilaian ini?" class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-[11px] rounded-xl transition cursor-pointer">Hapus</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-slate-400 font-semibold text-xs">
                            Belum ada riwayat penilaian praktik manual pada kelas ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-4 border-t border-slate-100">
        {{ $evaluations->links() }}
    </div>

    @if(isset($showScannerModal) && $showScannerModal)
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs transition-opacity" 
                 @click="stopScanner(); $wire.set('showScannerModal', false)"></div>

            <div class="min-h-screen px-4 flex items-center justify-center relative z-10 py-6">
                <div class="bg-white w-full max-w-md rounded-3xl border border-slate-200 shadow-2xl p-6 space-y-4 text-center">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h3 class="text-sm font-extrabold text-[#1E1B4B]">Pindai QR Evaluasi Mahasiswa</h3>
                        <button type="button" 
                                @click="stopScanner(); $wire.set('showScannerModal', false)" 
                                class="text-slate-400 hover:text-slate-600 transition cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <template x-if="cameras.length > 1">
                        <div class="text-left">
                            <label class="block text-[10px] font-bold text-slate-500 mb-1">Pilih Kamera:</label>
                            <select x-model="selectedCameraId" @change="runCamera()" class="w-full px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none">
                                <template x-for="cam in cameras" :key="cam.id">
                                    <option :value="cam.id" x-text="cam.label || 'Kamera ' + cam.id"></option>
                                </template>
                            </select>
                        </div>
                    </template>

                    <template x-if="errorMessage">
                        <div class="p-3 bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold rounded-xl text-left">
                            <span x-text="errorMessage"></span>
                        </div>
                    </template>

                    <div id="qr-reader" class="w-full rounded-2xl overflow-hidden border border-slate-200 bg-slate-900 min-h-[250px] relative"></div>

                    <p class="text-[11px] text-slate-400 font-medium">Jika layar kamera hitam/kosong, pastikan Anda telah memberikan izin *Allow Camera* di peramban.</p>
                </div>
            </div>
        </div>
    @endif
    @if($showModal)
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="fixed inset-0 bg-slate-950/50 backdrop-blur-xs transition-opacity" wire:click="closeModal"></div>

            <div class="min-h-screen px-4 flex items-center justify-center relative z-10 py-6">
                <div class="bg-white w-full max-w-lg rounded-3xl border border-slate-200 shadow-2xl p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h3 class="text-sm font-extrabold text-[#1E1B4B]">{{ $editingId ? 'Edit Nilai Praktik' : 'Input Penilaian Praktik Manual' }}</h3>
                        <button type="button" wire:click="closeModal" class="text-slate-400 hover:text-slate-600 transition cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <form wire:submit.prevent="saveEvaluation" class="space-y-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Mahasiswa</label>
                            <select wire:model="student_id" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-900 focus:bg-white focus:border-violet-600 focus:outline-none transition">
                                <option value="">-- Pilih Mahasiswa --</option>
                                @foreach($students as $s)
                                    <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->email }})</option>
                                @endforeach
                            </select>
                            @error('student_id') <span class="text-[10px] text-rose-500 font-bold block mt-1">{{ $message }}</span> @enderror
                        </div>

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
                            <button type="button" wire:click="closeModal" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition cursor-pointer">Batal</button>
                            <button type="submit" class="px-5 py-2 bg-violet-600 hover:bg-violet-700 text-white font-bold text-xs rounded-xl shadow-xs transition cursor-pointer">Simpan Penilaian</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
</div>