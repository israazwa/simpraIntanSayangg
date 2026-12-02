<div class="min-h-[calc(100dvh-4rem)] py-12 bg-[#F8FAFC] flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md p-6 sm:p-8 rounded-3xl border border-[#D9E2F2] shadow-xl space-y-6">
        
        <div class="text-center flex flex-col items-center space-y-2">
            <div class="w-16 h-16 rounded-lg flex items-center justify-center font-bold text-sm">
                <img src="{{ asset('logo.png') }}" alt="logo">
            </div>
            <h2 class="text-xl font-extrabold text-[#1E1B4B]">Pilih Kelas Pembelajaran</h2>
            <p class="text-xs text-[#6B7280]">Masukkan kode kelas dari dosen Anda atau masuk sebagai pengunjung untuk mencoba.</p>
        </div>

        <form wire:submit.prevent="prepareJoinClass" class="space-y-4 pt-2">
            <div>
                <label class="block text-xs font-bold text-[#1E1B4B] mb-1">Kode Unik Kelas</label>
                <input wire:model="classCode" 
                       type="text" 
                       placeholder="Contoh: KLS-99A2" 
                       class="w-full py-2.5 px-4 bg-[#F8FAFC] border border-[#D9E2F2] rounded-xl text-xs font-mono font-bold text-[#1E1B4B] uppercase focus:outline-none focus:border-[#8B5CF6] focus:bg-white transition" />
                @error('classCode') 
                    <span class="text-[11px] font-bold text-rose-600 mt-1 block">{{ $message }}</span> 
                @enderror
            </div>

            <button type="submit" 
                    wire:target="prepareJoinClass"
                    wire:loading.attr="disabled"
                    class="w-full py-3 bg-[#8B5CF6] hover:bg-[#7C3AED] text-white font-bold text-xs rounded-xl shadow-md transition cursor-pointer disabled:opacity-50 flex items-center justify-center gap-2">
                <svg wire:loading wire:target="prepareJoinClass" class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span wire:loading.remove wire:target="prepareJoinClass">Masuk dengan Kode</span>
                <span wire:loading wire:target="prepareJoinClass">Memeriksa Kode...</span>
            </button>
        </form>

        <div class="relative flex items-center justify-center">
            <div class="border-t border-[#D9E2F2] w-full"></div>
            <span class="bg-white px-3 text-[10px] font-bold text-[#6B7280] uppercase tracking-wider absolute">Atau</span>
        </div>

        <div>
            <button type="button" 
                    wire:click="openGuestModal" 
                    wire:target="openGuestModal"
                    wire:loading.attr="disabled"
                    class="w-full py-3 bg-white border border-[#D9E2F2] hover:bg-slate-50 text-[#1E1B4B] font-bold text-xs rounded-xl transition cursor-pointer flex items-center justify-center gap-2 disabled:opacity-50">
                <svg wire:loading.remove wire:target="openGuestModal" class="w-4 h-4 text-[#8B5CF6]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <svg wire:loading wire:target="openGuestModal" class="animate-spin w-4 h-4 text-[#8B5CF6]" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span wire:loading.remove wire:target="openGuestModal">Masuk sebagai Pengunjung (Guest)</span>
                <span wire:loading wire:target="openGuestModal">Menyiapkan Akses Guest...</span>
            </button>
        </div>

    </div>

    <div x-data="{ open: @entangle('isClassTermsModalOpen') }" x-show="open" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div class="fixed inset-0 bg-[#1E1B4B]/45 backdrop-blur-xs"></div>
        <div class="min-h-screen px-4 py-6 flex items-center justify-center">
            <div class="bg-white w-full max-w-lg p-6 rounded-3xl border border-[#D9E2F2] shadow-2xl relative z-10 space-y-4">
                
                <div class="flex items-center justify-between border-b border-[#D9E2F2] pb-3.5">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-violet-100 text-[#8B5CF6] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-extrabold text-[#1E1B4B]">Konfirmasi Bergabung ke Kelas</h3>
                            <p class="text-[11px] text-[#6B7280]">Tinjau detail kelas dan persetujuan penggunaan platform</p>
                        </div>
                    </div>

                    <button type="button"
                            wire:click="closeClassTermsModal"
                            wire:target="closeClassTermsModal"
                            wire:loading.attr="disabled"
                            class="p-1.5 rounded-lg text-[#6B7280] hover:text-[#1E1B4B] hover:bg-slate-100 transition cursor-pointer disabled:opacity-50">
                        <svg wire:loading.remove wire:target="closeClassTermsModal" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        <svg wire:loading wire:target="closeClassTermsModal" class="animate-spin w-4 h-4 text-[#8B5CF6]" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </button>
                </div>

                <div class="p-3.5 rounded-2xl bg-[#F8F5FF] border border-violet-200/80 space-y-1.5 text-xs">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[#6B7280]">Nama Kelas</span>
                        <span class="font-extrabold text-[#1E1B4B] text-right">{{ $pendingClassName }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[#6B7280]">Kode Kelas</span>
                        <span class="font-mono font-bold text-[#8B5CF6]">{{ $pendingClassCode }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[#6B7280]">Institusi</span>
                        <span class="font-semibold text-[#1E1B4B] text-right">{{ $pendingUniversityName }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[#6B7280]">Dosen Pengampu</span>
                        <span class="font-semibold text-[#1E1B4B] text-right">{{ $pendingDosenName }}</span>
                    </div>
                </div>

                <div class="space-y-2">
                    <span class="block text-xs font-extrabold text-[#1E1B4B]">
                        Syarat & Ketentuan Penggunaan Platform SIMPRA
                    </span>
                    <div class="max-h-36 overflow-y-auto p-3.5 rounded-2xl bg-[#F8FAFC] border border-[#D9E2F2] text-[11px] text-slate-600 leading-relaxed space-y-2">
                        <p>Dengan bergabung ke dalam kelas pembelajaran pada platform <strong>SIMPRA</strong>, Anda menyetujui ketentuan berikut:</p>
                        <ol class="list-decimal pl-4 space-y-1.5">
                            <li><strong>Data Identitas Akun Google & Profil Akademik:</strong> Nama lengkap, alamat email Google, foto profil, NIM, serta institusi asal yang Anda gunakan akan dicatat dan ditautkan ke kelas terpilih untuk identifikasi mahasiswa serta administrasi akademik oleh dosen pengampu.</li>
                            <li><strong>Perekaman Progres Belajar & Hasil Evaluasi:</strong> Seluruh riwayat akses materi, interaksi model 3D/AR, jawaban pretest, kuis, posttest, beserta skor evaluasi akan disimpan dan dicatat oleh sistem untuk penilaian pembelajaran.</li>
                            <li><strong>Log Percakapan Asisten AI:</strong> Setiap pertanyaan dan interaksi Anda dengan asisten AI di dalam platform akan direkam untuk pemantauan relevansi materi, kualitas jawaban, serta pengembangan fitur pembelajaran.</li>
                            <li><strong>Etika & Kerahasiaan Akademik:</strong> Anda setuju untuk menggunakan fitur platform dan asisten AI secara etis serta menjaga kerahasiaan soal evaluasi, materi ajar, dan kode unik kelas.</li>
                        </ol>
                    </div>
                </div>

                <div class="w-full rounded-2xl bg-white border border-orange-200/90 border-l-4 border-l-orange-500 shadow-xs overflow-hidden flex items-stretch">
                    <div class="w-1/5 bg-orange-50/70 border-r border-orange-100 flex items-center justify-center p-3 shrink-0">
                        <div class="w-10 h-10 rounded-xl bg-red-50 border border-red-200/80 text-red-600 flex items-center justify-center">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M9.401 3.003c1.155-2 4.043-2 5.197 0l7.355 12.748c1.154 2-.29 4.5-2.599 4.5H4.645c-2.309 0-3.752-2.5-2.598-4.5L9.4 3.003zM12 8.25a.75.75 0 01.75.75v3.75a.75.75 0 01-1.5 0V9a.75.75 0 01.75-.75zm0 8.25a.75.75 0 100-1.5.75.75 0 000 1.5z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                    <div class="w-4/5 p-3.5 flex items-center">
                        <p class="text-[11px] text-slate-600 leading-relaxed">
                            <span class="block font-extrabold text-[#1E1B4B] mb-0.5">Pemberitahuan Penggunaan Data</span>
                            Dengan melanjutkan proses ini, seluruh data akun, profil akademik, aktivitas belajar, hasil evaluasi, dan log percakapan AI Anda akan diserahkan kepada <strong class="font-bold text-orange-700">developer</strong> untuk studi dan pengembangan lainnya.
                        </p>
                    </div>
                </div>

                <div x-data="{
                        agreed: @entangle('agreeClassTerms'),
                        dragging: false,
                        confirmed: false,
                        showCheckboxWarning: false,
                        startX: 0,
                        offsetX: 0,
                        maxSlide: 0,
                        trackWidth: 0,
                        get fillWidth() {
                            if (this.confirmed) return this.trackWidth;
                            return this.offsetX > 0 ? this.offsetX + 48 : 0;
                        },
                        attemptBlocked() {
                            if (!this.agreed) {
                                this.showCheckboxWarning = true;
                            }
                        },
                        startDrag(e) {
                            if (!this.agreed) {
                                this.showCheckboxWarning = true;
                                return;
                            }
                            if (this.confirmed) return;
                            this.showCheckboxWarning = false;
                            this.dragging = true;
                            const clientX = e.type.includes('touch') ? e.touches[0].clientX : e.clientX;
                            this.startX = clientX - this.offsetX;
                            this.trackWidth = this.$refs.track.offsetWidth;
                            this.maxSlide = this.trackWidth - this.$refs.thumb.offsetWidth - 8;
                        },
                        onDrag(e) {
                            if (!this.dragging || this.confirmed) return;
                            const clientX = e.type.includes('touch') ? e.touches[0].clientX : e.clientX;
                            const nextX = Math.max(0, Math.min(clientX - this.startX, this.maxSlide));
                            this.offsetX = nextX;
                            if (this.maxSlide > 0 && nextX >= this.maxSlide * 0.92) {
                                this.offsetX = this.maxSlide;
                                this.dragging = false;
                                this.confirmed = true;
                                $wire.confirmJoinClassWithCode();
                            }
                        },
                        endDrag() {
                            if (!this.dragging) return;
                            this.dragging = false;
                            if (!this.confirmed) {
                                this.offsetX = 0;
                            }
                        },
                        resetSlider() {
                            this.dragging = false;
                            this.confirmed = false;
                            this.offsetX = 0;
                        }
                    }"
                    x-on:mousemove.window="onDrag($event)"
                    x-on:mouseup.window="endDrag()"
                    x-on:touchmove.window="onDrag($event)"
                    x-on:touchend.window="endDrag()"
                    x-on:reset-class-slider.window="resetSlider()"
                    x-effect="if (agreed) { showCheckboxWarning = false; } else { resetSlider(); }"
                    class="space-y-3 pt-1">

                    <div class="space-y-1">
                        <label :class="showCheckboxWarning && !agreed ? 'border-rose-400 bg-rose-50/70' : 'border-[#D9E2F2] bg-slate-50/80 hover:border-[#8B5CF6]/60'"
                               class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border transition-colors cursor-pointer">
                            <input type="checkbox"
                                   wire:model.live="agreeClassTerms"
                                   class="w-4 h-4 rounded border-slate-300 text-[#8B5CF6] focus:ring-[#8B5CF6] cursor-pointer shrink-0" />
                            <span class="text-xs font-semibold text-[#1E1B4B]">
                                Saya setuju dengan Syarat & Ketentuan yang berlaku.
                            </span>
                        </label>

                        <p x-show="showCheckboxWarning && !agreed" x-cloak class="text-[11px] font-bold text-rose-600 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                            </svg>
                            <span>Harus dicentang terlebih dahulu sebelum menggeser konfirmasi.</span>
                        </p>

                        @error('agreeClassTerms')
                            <span class="text-[11px] font-bold text-rose-600 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div x-ref="track"
                         x-on:click="attemptBlocked()"
                         :class="!agreed ? 'bg-slate-200/80 border-slate-300 cursor-not-allowed' : (confirmed || offsetX > 0 ? 'bg-[#F3E8FF] border-emerald-500' : 'bg-[#F3E8FF] border-[#8B5CF6]/45')"
                         class="relative h-12 w-full rounded-2xl border p-1 select-none overflow-hidden transition-colors duration-200">

                        <div x-show="agreed && (offsetX > 0 || confirmed)"
                             :class="dragging ? 'transition-none' : 'transition-all duration-300 ease-out'"
                             :style="'width: ' + fillWidth + 'px'"
                             class="absolute inset-y-0 left-0 bg-emerald-500 pointer-events-none"></div>

                        <div class="absolute inset-0 flex items-center justify-center pointer-events-none px-12">
                            <span wire:loading.remove wire:target="confirmJoinClassWithCode"
                                  x-text="!agreed ? 'Centang persetujuan di atas dahulu' : (confirmed ? 'Disetujui! Membuka kelas...' : 'Geser ke kanan untuk masuk kelas →')"
                                  :class="!agreed ? 'text-slate-500' : 'text-[#5B21B6]'"
                                  class="text-xs font-extrabold tracking-wide text-center truncate">
                            </span>
                        </div>

                        <div x-show="agreed && (offsetX > 0 || confirmed)"
                             :class="dragging ? 'transition-none' : 'transition-all duration-300 ease-out'"
                             :style="'clip-path: inset(0 calc(100% - ' + fillWidth + 'px) 0 0)'"
                             class="absolute inset-0 flex items-center justify-center pointer-events-none px-12">
                            <span wire:loading.remove wire:target="confirmJoinClassWithCode"
                                  x-text="confirmed ? 'Disetujui! Membuka kelas...' : 'Geser ke kanan untuk masuk kelas →'"
                                  class="text-xs font-extrabold tracking-wide text-center truncate text-white">
                            </span>
                            <span wire:loading wire:target="confirmJoinClassWithCode"
                                  class="text-xs font-extrabold text-white inline-flex items-center gap-1.5">
                                <svg class="animate-spin w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Mendaftarkan ke kelas...
                            </span>
                        </div>

                        <div x-ref="thumb"
                             x-on:mousedown.prevent="startDrag($event)"
                             x-on:touchstart.passive="startDrag($event)"
                             :style="'transform: translateX(' + offsetX + 'px)'"
                             :class="[
                                 dragging ? 'transition-none' : 'transition-all duration-300 ease-out',
                                 !agreed
                                     ? 'bg-slate-400 text-white cursor-not-allowed'
                                     : (confirmed || offsetX > 0
                                         ? 'bg-emerald-600 text-white cursor-grabbing shadow-md'
                                         : 'bg-[#8B5CF6] hover:bg-[#7C3AED] text-white cursor-grab active:cursor-grabbing shadow-md')
                             ]"
                             class="relative z-10 h-10 w-11 rounded-xl flex items-center justify-center">
                            <svg wire:loading.remove wire:target="confirmJoinClassWithCode" x-show="!confirmed" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                            <svg wire:loading.remove wire:target="confirmJoinClassWithCode" x-show="confirmed" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            <svg wire:loading wire:target="confirmJoinClassWithCode" class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="flex justify-end pt-1">
                        <button type="button"
                                wire:click="closeClassTermsModal"
                                wire:target="closeClassTermsModal"
                                wire:loading.attr="disabled"
                                class="px-4 py-2 bg-white border border-[#D9E2F2] text-[#1E1B4B] font-bold text-xs rounded-xl hover:bg-slate-50 transition cursor-pointer disabled:opacity-50 inline-flex items-center gap-1.5">
                            <svg wire:loading wire:target="closeClassTermsModal" class="animate-spin w-3.5 h-3.5 text-[#1E1B4B]" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span wire:loading.remove wire:target="closeClassTermsModal">Batal</span>
                            <span wire:loading wire:target="closeClassTermsModal">Menutup...</span>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div x-data="{ open: @entangle('isGuestModalOpen') }" x-show="open" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div class="fixed inset-0 bg-[#1E1B4B]/45 backdrop-blur-xs"></div>
        <div class="min-h-screen px-4 py-6 flex items-center justify-center">
            
            <div class="bg-white w-full max-w-lg p-6 rounded-3xl border border-[#D9E2F2] shadow-2xl relative z-10 space-y-4">
                
                <div class="flex items-center justify-between border-b border-[#D9E2F2] pb-3.5">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center font-bold shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-extrabold text-[#1E1B4B]">Konfirmasi Akses Guest</h3>
                            <p class="text-[11px] text-[#6B7280]">Mode pengunjung & persetujuan penggunaan platform</p>
                        </div>
                    </div>

                    <button type="button" 
                            wire:click="closeGuestModal"
                            wire:target="closeGuestModal"
                            wire:loading.attr="disabled"
                            class="p-1.5 rounded-lg text-[#6B7280] hover:text-[#1E1B4B] hover:bg-slate-100 transition cursor-pointer disabled:opacity-50">
                        <svg wire:loading.remove wire:target="closeGuestModal" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        <svg wire:loading wire:target="closeGuestModal" class="animate-spin w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </button>
                </div>

                <div class="space-y-2">
                    <span class="block text-xs font-extrabold text-[#1E1B4B]">
                        Syarat & Ketentuan Mode Pengunjung (Guest)
                    </span>
                    <div class="max-h-36 overflow-y-auto p-3.5 rounded-2xl bg-[#F8FAFC] border border-[#D9E2F2] text-[11px] text-slate-600 leading-relaxed space-y-1.5">
                        <p>Dengan masuk ke ruang <strong>Kelas Guest SIMPRA</strong>, Anda menyetujui ketentuan berikut:</p>
                        <ol class="list-decimal pl-4 space-y-1.5">
                            <li><strong>Data Identitas Akun Google:</strong> Nama lengkap, alamat email Google, dan foto profil yang Anda gunakan saat masuk akan dicatat serta ditautkan ke sesi Guest untuk identifikasi peserta uji coba. <strong>(bila menggunakan akun Google)</strong></li>
                            <li><strong>Pencatatan Aktivitas Belajar & Evaluasi:</strong> Seluruh riwayat akses materi, interaksi model 3D/AR, serta jawaban dan skor latihan evaluasi selama sesi Guest akan disimpan oleh sistem.</li>
                            <li><strong>Log Percakapan Asisten AI:</strong> Setiap pertanyaan dan interaksi Anda dengan asisten AI akan direkam untuk pemantauan kualitas jawaban dan pengembangan fitur pembelajaran.</li>
                            <li><strong>Sifat Akses Uji Coba & Etika Penggunaan:</strong> Kelas Guest ditujukan untuk pengenalan fitur platform SIMPRA (tidak menggantikan penilaian kelas perkuliahan reguler) dan wajib digunakan secara etis sesuai tujuan pembelajaran.</li>
                        </ol>
                    </div>
                </div>

                <div class="w-full rounded-2xl bg-white border border-orange-200/90 border-l-4 border-l-orange-500 shadow-xs overflow-hidden flex items-stretch">
                    <div class="w-1/5 bg-orange-50/70 border-r border-orange-100 flex items-center justify-center p-3 shrink-0">
                        <div class="w-10 h-10 rounded-xl bg-red-50 border border-red-200/80 text-red-600 flex items-center justify-center">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M9.401 3.003c1.155-2 4.043-2 5.197 0l7.355 12.748c1.154 2-.29 4.5-2.599 4.5H4.645c-2.309 0-3.752-2.5-2.598-4.5L9.4 3.003zM12 8.25a.75.75 0 01.75.75v3.75a.75.75 0 01-1.5 0V9a.75.75 0 01.75-.75zm0 8.25a.75.75 0 100-1.5.75.75 0 000 1.5z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                    <div class="w-4/5 p-3.5 flex items-center">
                        <p class="text-[11px] text-slate-600 leading-relaxed">
                            <span class="block font-extrabold text-[#1E1B4B] mb-0.5">Pemberitahuan Penggunaan Data</span>
                            Dengan melanjutkan akses Guest ini, seluruh data akun, aktivitas belajar, latihan evaluasi, dan log percakapan AI Anda akan diserahkan kepada <strong class="font-bold text-orange-700">developer</strong> untuk studi dan pengembangan lainnya.
                        </p>
                    </div>
                </div>

                <div x-data="{
                        agreed: @entangle('agreeGuestTerms'),
                        dragging: false,
                        confirmed: false,
                        showCheckboxWarning: false,
                        startX: 0,
                        offsetX: 0,
                        maxSlide: 0,
                        trackWidth: 0,
                        get fillWidth() {
                            if (this.confirmed) return this.trackWidth;
                            return this.offsetX > 0 ? this.offsetX + 48 : 0;
                        },
                        attemptBlocked() {
                            if (!this.agreed) {
                                this.showCheckboxWarning = true;
                            }
                        },
                        startDrag(e) {
                            if (!this.agreed) {
                                this.showCheckboxWarning = true;
                                return;
                            }
                            if (this.confirmed) return;
                            this.showCheckboxWarning = false;
                            this.dragging = true;
                            const clientX = e.type.includes('touch') ? e.touches[0].clientX : e.clientX;
                            this.startX = clientX - this.offsetX;
                            this.trackWidth = this.$refs.track.offsetWidth;
                            this.maxSlide = this.trackWidth - this.$refs.thumb.offsetWidth - 8;
                        },
                        onDrag(e) {
                            if (!this.dragging || this.confirmed) return;
                            const clientX = e.type.includes('touch') ? e.touches[0].clientX : e.clientX;
                            const nextX = Math.max(0, Math.min(clientX - this.startX, this.maxSlide));
                            this.offsetX = nextX;
                            if (this.maxSlide > 0 && nextX >= this.maxSlide * 0.92) {
                                this.offsetX = this.maxSlide;
                                this.dragging = false;
                                this.confirmed = true;
                                $wire.confirmJoinAsGuest();
                            }
                        },
                        endDrag() {
                            if (!this.dragging) return;
                            this.dragging = false;
                            if (!this.confirmed) {
                                this.offsetX = 0;
                            }
                        },
                        resetSlider() {
                            this.dragging = false;
                            this.confirmed = false;
                            this.offsetX = 0;
                        }
                    }"
                    x-on:mousemove.window="onDrag($event)"
                    x-on:mouseup.window="endDrag()"
                    x-on:touchmove.window="onDrag($event)"
                    x-on:touchend.window="endDrag()"
                    x-on:reset-guest-slider.window="resetSlider()"
                    x-effect="if (agreed) { showCheckboxWarning = false; } else { resetSlider(); }"
                    class="space-y-3 pt-1">

                    <div class="space-y-1">
                        <label :class="showCheckboxWarning && !agreed ? 'border-rose-400 bg-rose-50/70' : 'border-[#D9E2F2] bg-slate-50/80 hover:border-[#8B5CF6]/60'"
                               class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border transition-colors cursor-pointer">
                            <input type="checkbox"
                                   wire:model.live="agreeGuestTerms"
                                   class="w-4 h-4 rounded border-slate-300 text-[#8B5CF6] focus:ring-[#8B5CF6] cursor-pointer shrink-0" />
                            <span class="text-xs font-semibold text-[#1E1B4B]">
                                Saya setuju dengan Syarat & Ketentuan yang berlaku.
                            </span>
                        </label>

                        <p x-show="showCheckboxWarning && !agreed" x-cloak class="text-[11px] font-bold text-rose-600 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                            </svg>
                            <span>Harus dicentang terlebih dahulu sebelum menggeser konfirmasi.</span>
                        </p>

                        @error('agreeGuestTerms')
                            <span class="text-[11px] font-bold text-rose-600 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div x-ref="track"
                         x-on:click="attemptBlocked()"
                         :class="!agreed ? 'bg-slate-200/80 border-slate-300 cursor-not-allowed' : (confirmed || offsetX > 0 ? 'bg-[#F3E8FF] border-emerald-500' : 'bg-[#F3E8FF] border-[#8B5CF6]/45')"
                         class="relative h-12 w-full rounded-2xl border p-1 select-none overflow-hidden transition-colors duration-200">

                        <div x-show="agreed && (offsetX > 0 || confirmed)"
                             :class="dragging ? 'transition-none' : 'transition-all duration-300 ease-out'"
                             :style="'width: ' + fillWidth + 'px'"
                             class="absolute inset-y-0 left-0 bg-emerald-500 pointer-events-none"></div>

                        <div class="absolute inset-0 flex items-center justify-center pointer-events-none px-12">
                            <span wire:loading.remove wire:target="confirmJoinAsGuest"
                                  x-text="!agreed ? 'Centang persetujuan di atas dahulu' : (confirmed ? 'Disetujui! Membuka akses Guest...' : 'Geser ke kanan untuk masuk Guest →')"
                                  :class="!agreed ? 'text-slate-500' : 'text-[#5B21B6]'"
                                  class="text-xs font-extrabold tracking-wide text-center truncate">
                            </span>
                        </div>

                        <div x-show="agreed && (offsetX > 0 || confirmed)"
                             :class="dragging ? 'transition-none' : 'transition-all duration-300 ease-out'"
                             :style="'clip-path: inset(0 calc(100% - ' + fillWidth + 'px) 0 0)'"
                             class="absolute inset-0 flex items-center justify-center pointer-events-none px-12">
                            <span wire:loading.remove wire:target="confirmJoinAsGuest"
                                  x-text="confirmed ? 'Disetujui! Membuka akses Guest...' : 'Geser ke kanan untuk masuk Guest →'"
                                  class="text-xs font-extrabold tracking-wide text-center truncate text-white">
                            </span>
                            <span wire:loading wire:target="confirmJoinAsGuest"
                                  class="text-xs font-extrabold text-white inline-flex items-center gap-1.5">
                                Memproses akses Guest...
                            </span>
                        </div>

                        <div x-ref="thumb"
                             x-on:mousedown.prevent="startDrag($event)"
                             x-on:touchstart.passive="startDrag($event)"
                             :style="'transform: translateX(' + offsetX + 'px)'"
                             :class="[
                                 dragging ? 'transition-none' : 'transition-all duration-300 ease-out',
                                 !agreed
                                     ? 'bg-slate-400 text-white cursor-not-allowed'
                                     : (confirmed || offsetX > 0
                                         ? 'bg-emerald-600 text-white cursor-grabbing shadow-md'
                                         : 'bg-[#8B5CF6] hover:bg-[#7C3AED] text-white cursor-grab active:cursor-grabbing shadow-md')
                             ]"
                             class="relative z-10 h-10 w-11 rounded-xl flex items-center justify-center">
                            <svg wire:loading.remove wire:target="confirmJoinAsGuest" x-show="!confirmed" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                            <svg wire:loading.remove wire:target="confirmJoinAsGuest" x-show="confirmed" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            <svg wire:loading wire:target="confirmJoinAsGuest" class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="flex justify-end pt-1">
                        <button type="button" 
                                wire:click="closeGuestModal"
                                wire:target="closeGuestModal"
                                wire:loading.attr="disabled"
                                class="px-4 py-2 bg-white border border-[#D9E2F2] text-[#1E1B4B] font-bold text-xs rounded-xl hover:bg-slate-50 transition cursor-pointer disabled:opacity-50 inline-flex items-center gap-1.5">
                            <svg wire:loading wire:target="closeGuestModal" class="animate-spin w-3.5 h-3.5 text-[#1E1B4B]" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span wire:loading.remove wire:target="closeGuestModal">Batal</span>
                            <span wire:loading wire:target="closeGuestModal">Menutup...</span>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>