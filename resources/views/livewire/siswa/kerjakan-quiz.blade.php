@php
    $answeredCount = collect($answers)->filter(fn($val) => $val !== null && trim((string)$val) !== '')->count();
    $doubtCount = collect($doubtful)->filter()->count();
    $unansweredCount = max(0, $totalQuestions - $answeredCount);
@endphp

<div x-data="{
        seconds: @entangle('remainingSeconds'),
        showWarningModal: false,
        showMobileNav: false,
        showSubmitModal: false,
        openingMobileNav: false,
        closingMobileNav: false,
        closingWarning: false,
        closingSubmit: false,
        warningMsg: '',
        
        initTimer() {
            let interval = setInterval(() => {
                if (this.seconds > 0) {
                    this.seconds--;
                } else {
                    clearInterval(interval);
                    $wire.submitQuiz('Waktu pengerjaan telah habis.');
                }
            }, 1000);
        },

        formatTime(sec) {
            const h = Math.floor(sec / 3600);
            const m = Math.floor((sec % 3600) / 60);
            const s = sec % 60;
            if (h > 0) {
                return [h, m, s].map(v => v < 10 ? '0' + v : v).join(':');
            }
            return [m, s].map(v => v < 10 ? '0' + v : v).join(':');
        },

        openMobileDrawer() {
            this.openingMobileNav = true;
            setTimeout(() => {
                this.showMobileNav = true;
                this.openingMobileNav = false;
            }, 120);
        },

        closeMobileDrawer() {
            this.closingMobileNav = true;
            setTimeout(() => {
                this.showMobileNav = false;
                this.closingMobileNav = false;
            }, 120);
        },

        closeWarning() {
            this.closingWarning = true;
            setTimeout(() => {
                this.showWarningModal = false;
                this.closingWarning = false;
            }, 120);
        },

        closeSubmit() {
            this.closingSubmit = true;
            setTimeout(() => {
                this.showSubmitModal = false;
                this.closingSubmit = false;
            }, 120);
        }
     }"
     x-init="initTimer()"
     @keydown.escape.window="if (showSubmitModal) closeSubmit(); if (showMobileNav) closeMobileDrawer();"
     class="flex flex-col min-h-screen bg-purple-100/60 font-sans relative"
     @copy.prevent @cut.prevent @paste.prevent
     @keydown.window="
        if (event.ctrlKey && ['c', 'v', 'x', 'u', 'a', 'p', 's'].includes(event.key.toLowerCase())) event.preventDefault();
        if (event.key === 'F12' || (event.ctrlKey && event.shiftKey && ['i', 'j', 'c'].includes(event.key.toLowerCase()))) event.preventDefault();
     ">

    <header class="bg-white/80 backdrop-blur-md border-b border-slate-200/60 px-3.5 sm:px-8 py-3 flex items-center justify-between sticky top-0 z-40">
        <div class="flex items-center gap-2">
            <button type="button" 
                    @click="openMobileDrawer()"
                    :disabled="openingMobileNav"
                    class="lg:hidden px-3 py-1.5 rounded-xl bg-slate-100 text-violet-700 hover:bg-violet-50 border border-slate-200/80 text-xs font-bold flex items-center gap-1.5 cursor-pointer transition disabled:opacity-60">
                <svg x-show="!openingMobileNav" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="openingMobileNav" x-cloak class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                </svg>
                <span x-text="openingMobileNav ? 'Membuka...' : 'Daftar Soal'">Daftar Soal</span>
            </button>
        </div>

        <div class="flex items-center gap-2 bg-slate-900 text-white px-3.5 py-1.5 rounded-2xl shadow-2xs border border-slate-800">
            <svg class="w-4 h-4 text-amber-400 shrink-0 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="text-xs text-slate-300 font-medium hidden sm:inline">Sisa Waktu:</span>
            <span class="text-xs sm:text-sm font-mono font-black text-amber-400 tracking-wider" x-text="formatTime(seconds)">00:00</span>
        </div>
    </header>

    <div class="flex-1 bg-slate-200/50 max-w-6xl w-full mx-auto p-3.5 sm:p-8 pb-24 lg:pb-8 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-8 space-y-6">
            @if($currentQuestion)
                <livewire:siswa.quiz.components.soal-card 
                    :question-id="$currentQuestion->id" 
                    :index="$currentIndex" 
                    :user-answer="$answers[$currentQuestion->id] ?? null"
                    :is-doubtful="$doubtful[$currentQuestion->id] ?? false"
                    wire:key="soal-card-{{ $currentQuestion->id }}" />
            @else
                <div class="bg-white p-6 rounded-3xl text-center text-slate-500 shadow-2xs border border-slate-200/70">
                    Memuat soal atau soal tidak ditemukan...
                </div>
            @endif
        </div>

        <div class="hidden lg:block lg:col-span-4 sticky top-20">
            <livewire:siswa.quiz.components.navigation-grid 
                :questions="$questions" 
                :current-index="$currentIndex" 
                :answers="$answers" 
                :doubtful="$doubtful" 
                wire:key="nav-grid-{{ $currentIndex }}-{{ count($answers) }}-{{ count($doubtful) }}" />
        </div>
    </div>

    @if($currentQuestion)
    <div class="fixed bottom-0 inset-x-0 z-30 bg-white/95 backdrop-blur-md border-t border-slate-200/80 px-3 py-2.5 sm:px-6 sm:py-3.5 shadow-lg">
        <div class="max-w-6xl mx-auto flex items-center justify-between gap-1.5 sm:gap-3 w-full">
            <!-- Tombol Sebelumnya -->
            <button type="button" 
                    wire:click="previousQuestion" 
                    wire:loading.attr="disabled"
                    wire:target="previousQuestion"
                    @disabled($currentIndex === 0)
                    class="flex-1 sm:flex-none px-2.5 sm:px-5 py-2 sm:py-2.5 bg-slate-100 hover:bg-slate-200 disabled:opacity-40 disabled:cursor-not-allowed text-slate-700 font-bold text-[11px] sm:text-xs rounded-xl transition cursor-pointer flex items-center justify-center gap-1.5 shrink-0">
                <svg wire:loading.remove wire:target="previousQuestion" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                <svg wire:loading wire:target="previousQuestion" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                </svg>
                <span wire:loading.remove wire:target="previousQuestion">Sebelumnya</span>
                <span wire:loading wire:target="previousQuestion">Memuat...</span>
            </button>

            <!-- Tombol Ragu-Ragu -->
            <button type="button" 
                    wire:click="toggleDoubtful({{ $currentQuestion->id }})"
                    wire:loading.attr="disabled"
                    wire:target="toggleDoubtful"
                    class="flex-1 sm:flex-none px-2.5 sm:px-5 py-2 sm:py-2.5 font-bold text-[11px] sm:text-xs rounded-xl border transition cursor-pointer disabled:opacity-60 disabled:cursor-wait flex items-center justify-center gap-1.5 shrink-0 {{ ($doubtful[$currentQuestion->id] ?? false) ? 'bg-amber-400 text-slate-900 border-amber-500 shadow-2xs' : 'bg-amber-50/80 text-amber-800 border-amber-200/80 hover:bg-amber-100' }}">
                <input wire:loading.remove wire:target="toggleDoubtful" type="checkbox" :checked="@js($doubtful[$currentQuestion->id] ?? false)" class="rounded text-amber-600 focus:ring-0 pointer-events-none w-3.5 h-3.5">
                <svg wire:loading wire:target="toggleDoubtful" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                </svg>
                <span wire:loading.remove wire:target="toggleDoubtful">Ragu-Ragu</span>
                <span wire:loading wire:target="toggleDoubtful">Menyimpan...</span>
            </button>

            @if($currentIndex < $totalQuestions - 1)
                <!-- Tombol Berikutnya -->
                <button type="button" 
                        wire:click="nextQuestion"
                        wire:loading.attr="disabled"
                        wire:target="nextQuestion"
                        class="flex-1 sm:flex-none px-2.5 sm:px-6 py-2 sm:py-2.5 bg-violet-600 hover:bg-violet-700 disabled:opacity-60 disabled:cursor-wait text-white font-bold text-[11px] sm:text-xs rounded-xl shadow-2xs transition cursor-pointer flex items-center justify-center gap-1.5 shrink-0">
                    <span wire:loading.remove wire:target="nextQuestion">Berikutnya</span>
                    <span wire:loading wire:target="nextQuestion">Memuat...</span>
                    <svg wire:loading.remove wire:target="nextQuestion" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    <svg wire:loading wire:target="nextQuestion" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                    </svg>
                </button>
            @else
                <!-- Tombol Selesai (Membuka Modal Konfirmasi) -->
                <button type="button" 
                        @click="showSubmitModal = true"
                        wire:loading.attr="disabled"
                        wire:target="submitQuiz"
                        class="flex-1 sm:flex-none px-2.5 sm:px-6 py-2 sm:py-2.5 bg-emerald-600 hover:bg-emerald-700 disabled:opacity-60 disabled:cursor-wait text-white font-bold text-[11px] sm:text-xs rounded-xl shadow-2xs transition cursor-pointer flex items-center justify-center gap-1.5 shrink-0">
                    <svg wire:loading.remove wire:target="submitQuiz" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    <svg wire:loading wire:target="submitQuiz" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                    </svg>
                    <span wire:loading.remove wire:target="submitQuiz">Selesai</span>
                    <span wire:loading wire:target="submitQuiz">Mengirim...</span>
                </button>
            @endif
        </div>
    </div>
    @endif

    <!-- Drawer Navigasi Soal (Mobile) -->
    <div x-show="showMobileNav" 
         class="fixed inset-0 z-50 lg:hidden flex flex-col justify-end" 
         x-cloak>
        <div x-show="showMobileNav"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-slate-900/30 backdrop-blur-xs" 
             @click="closeMobileDrawer()"></div>

        <div x-show="showMobileNav"
             x-transition:enter="transition cubic-bezier(0.16, 1, 0.3, 1) duration-300"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition cubic-bezier(0.7, 0, 0.84, 0) duration-200"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full"
             class="relative bg-white rounded-t-3xl shadow-2xl p-5 space-y-4 max-h-[80vh] overflow-y-auto z-10">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-sm font-extrabold text-slate-900">Daftar Soal</h3>
                <button type="button" 
                        @click="closeMobileDrawer()" 
                        :disabled="closingMobileNav"
                        class="p-1.5 rounded-xl text-slate-400 hover:text-slate-800 hover:bg-slate-100 transition cursor-pointer disabled:opacity-50">
                    <svg x-show="!closingMobileNav" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    <svg x-show="closingMobileNav" x-cloak class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                    </svg>
                </button>
            </div>
            <livewire:siswa.quiz.components.navigation-grid 
                :questions="$questions" 
                :current-index="$currentIndex" 
                :answers="$answers" 
                :doubtful="$doubtful" 
                wire:key="nav-grid-mobile-{{ $currentIndex }}-{{ count($answers) }}-{{ count($doubtful) }}" />
            <button type="button" 
                    @click="closeMobileDrawer()" 
                    :disabled="closingMobileNav"
                    class="w-full py-2.5 bg-slate-100 text-slate-700 font-bold text-xs rounded-xl hover:bg-slate-200 transition cursor-pointer disabled:opacity-60 flex items-center justify-center gap-2">
                <svg x-show="closingMobileNav" x-cloak class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                </svg>
                <span x-text="closingMobileNav ? 'Menutup...' : 'Tutup'">Tutup</span>
            </button>
        </div>
    </div>

    <!-- Modal Konfirmasi Pengumpulan Jawaban -->
    <div x-show="showSubmitModal" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div x-show="showSubmitModal"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs"
             @click="closeSubmit()"></div>

        <div class="min-h-screen px-4 flex items-center justify-center relative z-10">
            <div x-show="showSubmitModal"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                 class="bg-white w-full max-w-md p-6 rounded-3xl border border-slate-200 shadow-2xl space-y-5">

                <div class="text-center space-y-2">
                    <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center mx-auto border border-emerald-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900">Kumpulkan Jawaban Ujian?</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Pastikan seluruh jawaban sudah diperiksa. Setelah dikumpulkan, Anda tidak dapat mengubah jawaban kembali.
                    </p>
                </div>

                <!-- Ringkasan Status Pengerjaan -->
                <div class="grid grid-cols-3 gap-2.5 bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70 text-center">
                    <div class="bg-white p-2.5 rounded-xl border border-emerald-200/80">
                        <span class="block text-base font-black text-emerald-600">{{ $answeredCount }}</span>
                        <span class="text-[10px] font-bold text-slate-500 uppercase">Terjawab</span>
                    </div>
                    <div class="bg-white p-2.5 rounded-xl border border-amber-200/80">
                        <span class="block text-base font-black text-amber-500">{{ $doubtCount }}</span>
                        <span class="text-[10px] font-bold text-slate-500 uppercase">Ragu-Ragu</span>
                    </div>
                    <div class="bg-white p-2.5 rounded-xl border border-slate-200">
                        <span class="block text-base font-black text-slate-700">{{ $unansweredCount }}</span>
                        <span class="text-[10px] font-bold text-slate-500 uppercase">Kosong</span>
                    </div>
                </div>

                @if($unansweredCount > 0 || $doubtCount > 0)
                    <div class="p-3 rounded-xl bg-amber-50 border border-amber-200/80 text-[11px] text-amber-800 font-medium leading-relaxed">
                        Perhatian: Masih terdapat <strong>{{ $unansweredCount }} soal belum terjawab</strong> dan <strong>{{ $doubtCount }} soal ditandai ragu-ragu</strong>.
                    </div>
                @endif

                <div class="flex items-center gap-2.5 pt-1">
                    <!-- Tombol Batal dengan Loading State -->
                    <button type="button"
                            @click="closeSubmit()"
                            :disabled="closingSubmit"
                            wire:loading.attr="disabled"
                            wire:target="submitQuiz"
                            class="flex-1 py-2.5 px-4 bg-slate-100 hover:bg-slate-200 disabled:opacity-60 text-slate-700 font-bold text-xs rounded-xl transition cursor-pointer flex items-center justify-center gap-1.5">
                        <svg x-show="closingSubmit" x-cloak class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                        </svg>
                        <span x-text="closingSubmit ? 'Batal...' : 'Periksa Lagi'">Periksa Lagi</span>
                    </button>

                    <!-- Tombol Konfirmasi Kumpulkan dengan Loading State -->
                    <button type="button"
                            wire:click="submitQuiz"
                            wire:loading.attr="disabled"
                            wire:target="submitQuiz"
                            class="flex-1 py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 disabled:opacity-70 disabled:cursor-wait text-white font-bold text-xs rounded-xl shadow-xs transition cursor-pointer flex items-center justify-center gap-1.5">
                        <svg wire:loading.remove wire:target="submitQuiz" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                        <svg wire:loading wire:target="submitQuiz" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                        </svg>
                        <span wire:loading.remove wire:target="submitQuiz">Ya, Kumpulkan</span>
                        <span wire:loading wire:target="submitQuiz">Mengumpulkan...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Peringatan Sistem -->
    <div x-show="showWarningModal" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs"></div>
        <div class="min-h-screen px-4 flex items-center justify-center relative z-10">
            <div class="bg-white w-full max-w-md p-6 rounded-3xl border border-rose-200 shadow-2xl text-center space-y-4">
                <div class="w-12 h-12 bg-rose-100 text-rose-600 rounded-2xl flex items-center justify-center mx-auto border border-rose-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <h3 class="text-base font-extrabold text-slate-900">Pemberitahuan Sistem</h3>
                <p class="text-xs text-slate-600 leading-relaxed" x-text="warningMsg"></p>
                <button type="button" 
                        x-on:click="closeWarning()" 
                        :disabled="closingWarning"
                        class="w-full py-2.5 bg-rose-600 hover:bg-rose-700 disabled:opacity-60 text-white font-bold text-xs rounded-xl transition cursor-pointer flex items-center justify-center gap-2">
                    <svg x-show="closingWarning" x-cloak class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                    </svg>
                    <span x-text="closingWarning ? 'Memproses...' : 'Mengerti dan Lanjutkan'">Mengerti dan Lanjutkan</span>
                </button>
            </div>
        </div>
    </div>
</div>