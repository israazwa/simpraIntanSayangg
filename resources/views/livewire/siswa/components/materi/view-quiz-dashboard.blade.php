<div class="space-y-4 max-w-2xl mx-auto px-3 sm:px-0 pb-24 sm:pb-10" 
     @if(($cooldownSeconds ?? 0) > 0) wire:poll.1s="calculateCooldown" @endif>

    <div class="bg-white p-4 sm:p-6 rounded-2xl border border-slate-200 space-y-2">
        <div
            class="rounded-2xl border border-slate-200/80 bg-gradient-to-br from-white to-slate-50 p-4 sm:p-5">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                <!-- Quiz Type -->
                <div>
                    <span
                        class="inline-flex items-center rounded-md border border-violet-200 bg-violet-50 px-3 py-1 text-2xl font-bold text-purple-700">
                        {{ ucfirst($quiz->type) }}
                    </span>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-3 sm:gap-6">

                    <div class="text-center">
                        <p class="text-[11px] uppercase tracking-wide text-slate-400">
                            Durasi
                        </p>
                        <p class="mt-1 text-lg font-bold text-slate-800">
                            {{ $quiz->duration_minutes }}
                        </p>
                        <p class="text-xs text-slate-500">
                            Menit
                        </p>
                    </div>

                    <div class="text-center">
                        <p class="text-[11px] uppercase tracking-wide text-slate-400">
                            KKM
                        </p>
                        <p class="mt-1 text-lg font-bold text-slate-800">
                            {{ $quiz->passing_score }}
                        </p>
                        <p class="text-xs text-slate-500">
                            Minimal
                        </p>
                    </div>

                    <div class="text-center">
                        <p class="text-[11px] uppercase tracking-wide text-slate-400">
                            Soal
                        </p>
                        <p class="mt-1 text-lg font-bold text-slate-800">
                            {{ $quiz->questions->count() }}
                        </p>
                        <p class="text-xs text-slate-500">
                            Pertanyaan
                        </p>
                    </div>

                </div>

            </div>

        </div>

        <h1 class="text-base sm:text-xl font-bold text-slate-900 leading-snug">
            {{ $quiz->title }}
        </h1>
        @if($quiz->description)
            <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                {{ $quiz->description }}
            </p>
        @endif
    </div>

    @if($hasNoQuestions)
        <div class="bg-slate-50 p-4 sm:p-5 rounded-2xl border border-slate-200 space-y-1">
            <p class="text-sm font-semibold text-slate-800">Belum Ada Soal Tersedia</p>
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                Kuis ini belum memiliki butir soal yang perlu dikerjakan. Anda dapat langsung melanjutkan ke materi berikutnya.
            </p>
        </div>
    @elseif(($cooldownSeconds ?? 0) > 0)
        <div class="bg-amber-50 p-4 sm:p-5 rounded-2xl border border-amber-200 flex items-center justify-between gap-4">
            <div class="space-y-1">
                <p class="text-sm font-semibold text-amber-900">Jeda Sebelum Mengulang</p>
                <p class="text-xs text-amber-800 leading-relaxed">
                    Tunggu 2 menit untuk mempelajari kembali materi sebelum mengerjakan ulang.
                </p>
            </div>
            <div class="shrink-0 bg-white px-3.5 py-2 rounded-xl border border-amber-200 text-center">
                <span class="text-base sm:text-lg font-bold text-amber-700 tabular-nums">
                    {{ sprintf('%02d:%02d', floor($cooldownSeconds / 60), $cooldownSeconds % 60) }}
                </span>
            </div>
        </div>
    @endif

    @if(!$hasNoQuestions && $lastAttempt)
        @php
            $isPassed = ($lastAttempt->is_passed || $lastAttempt->score >= ($quiz->passing_score ?? 70)) && !$hasPendingEssay;
        @endphp

        <div class="bg-white p-4 sm:p-6 rounded-2xl border border-slate-200">
            <div class="flex items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        @if($hasPendingEssay)
                            <span class="px-2 py-0.5 rounded-md text-xs font-semibold bg-amber-100 text-amber-800">
                                Menunggu Penilaian Esai
                            </span>
                        @elseif($isPassed)
                            <span class="px-2 py-0.5 rounded-md text-xs font-semibold bg-emerald-100 text-emerald-800">
                                Lulus
                            </span>
                        @else
                            <span class="px-2 py-0.5 rounded-md text-xs font-semibold bg-rose-100 text-rose-800">
                                Belum Lulus
                            </span>
                        @endif

                        @if($lastAttempt->completed_at)
                            <span class="text-xs text-slate-400">
                                {{ $lastAttempt->completed_at->format('d M Y, H:i') }}
                            </span>
                        @endif
                    </div>

                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed pt-1">
                        @if($hasPendingEssay)
                            Koneksi penilai otomatis sempat terputus. Jawaban esai sudah tersimpan dan nilai akhir akan diperbarui setelah selesai diproses.
                        @elseif($isPassed)
                            @if($isLastModuleItem)
                                Selamat, Anda telah lulus KKM ({{ $quiz->passing_score }}) dan menyelesaikan seluruh rangkaian materi ini.
                            @else
                                Nilai sudah memenuhi KKM ({{ $quiz->passing_score }}). Silakan lanjut ke materi berikutnya.
                            @endif
                        @else
                            Nilai minimal kelulusan adalah {{ $quiz->passing_score }}. Pembahasan soal akan terbuka setelah Anda lulus KKM.
                        @endif
                    </p>
                </div>

                <div class="shrink-0 text-right pl-3 border-l border-slate-100">
                    <span class="text-xs text-slate-500 block">
                        {{ $hasPendingEssay ? 'Skor Sementara' : 'Nilai' }}
                    </span>
                    <div class="text-3xl sm:text-4xl font-bold tabular-nums {{ $hasPendingEssay ? 'text-amber-600' : ($isPassed ? 'text-emerald-600' : 'text-rose-600') }}">
                        {{ $lastAttempt->score }}<span class="text-sm font-normal text-slate-400">/100</span>
                    </div>
                </div>
            </div>
        </div>

        @if($isPassed && !empty($questionReviews))
            <div x-data="{
                    expanded: false,
                    hasOverflow: false,
                    checkOverflow() {
                        this.$nextTick(() => {
                            const box = this.$refs.reviewList;
                            if (!box) return;
                            this.hasOverflow = box.scrollHeight > box.clientHeight + 4;
                        });
                    }
                 }"
                 x-init="checkOverflow()"
                 @resize.window="if (!expanded) checkOverflow()"
                 class="bg-white p-4 sm:p-6 rounded-2xl border border-slate-200 space-y-3">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h2 class="text-sm sm:text-base font-bold text-slate-900">Pembahasan Soal & Jawaban Anda</h2>
                    <span class="text-xs text-slate-500">{{ count($questionReviews) }} soal</span>
                </div>

                <div class="relative">
                    <div x-ref="reviewList"
                         :class="expanded ? 'max-h-[460px] overflow-y-auto pr-1.5' : 'max-h-72 overflow-hidden'"
                         class="divide-y divide-slate-100 transition-all duration-200">
                        @foreach($questionReviews as $idx => $review)
                            <div class="py-3.5 first:pt-0 last:pb-0 space-y-2.5">
                                <div class="flex items-start justify-between gap-3">
                                    <p class="text-xs sm:text-sm font-semibold text-slate-900 leading-snug">
                                        {{ $idx + 1 }}. {{ $review['question_text'] }}
                                    </p>

                                    <span class="shrink-0 px-2 py-0.5 rounded-md text-xs font-semibold tabular-nums {{ $review['is_correct'] ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-700 border border-slate-200' }}">
                                        {{ $review['score_given'] }}/{{ $review['max_points'] }}
                                    </span>
                                </div>

                                <div class="bg-slate-50 p-3 rounded-xl space-y-1.5 text-xs sm:text-sm">
                                    <div>
                                        <span class="text-xs font-medium text-slate-500 block">Jawaban Anda:</span>
                                        <p class="text-slate-800 whitespace-pre-line leading-relaxed">{{ $review['user_answer_text'] }}</p>
                                    </div>

                                    @if(!empty($review['correct_answer_text']))
                                        <div class="pt-1.5 border-t border-slate-200/70">
                                            <span class="text-xs font-medium text-emerald-700 block">
                                                {{ $review['type'] === 'essay' ? 'Referensi Jawaban:' : 'Kunci Jawaban:' }}
                                            </span>
                                            <p class="text-slate-800 whitespace-pre-line leading-relaxed">{{ $review['correct_answer_text'] }}</p>
                                        </div>
                                    @endif
                                </div>

                                @if($review['type'] === 'essay' && !empty($review['feedback']))
                                    <p class="text-xs text-slate-600 leading-relaxed pl-3 border-l-2 border-violet-500">
                                        <span class="font-semibold text-slate-800">Catatan Evaluasi:</span>
                                        {{ $review['feedback'] }}
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <div x-show="hasOverflow && !expanded"
                         class="pointer-events-none absolute inset-x-0 bottom-0 h-12 bg-gradient-to-t from-white via-white/85 to-transparent"></div>
                </div>

                <div x-show="hasOverflow || expanded" x-cloak class="pt-2 border-t border-slate-100 flex justify-center">
                    <button type="button"
                            @click="expanded = !expanded"
                            class="inline-flex items-center gap-1.5 text-xs font-semibold text-violet-700 hover:text-violet-900 py-1 px-3 rounded-lg hover:bg-violet-50 transition cursor-pointer">
                        <span x-text="expanded ? 'Sembunyikan' : 'Lihat lebih lanjut (' + {{ count($questionReviews) }} + ' soal)'"></span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200"
                             :class="expanded ? 'rotate-180' : ''"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                </div>
            </div>
        @elseif(!$isPassed && !empty($essayEvaluations))
            <div x-data="{
                    expanded: false,
                    hasOverflow: false,
                    checkOverflow() {
                        this.$nextTick(() => {
                            const box = this.$refs.essayList;
                            if (!box) return;
                            this.hasOverflow = box.scrollHeight > box.clientHeight + 4;
                        });
                    }
                 }"
                 x-init="checkOverflow()"
                 @resize.window="if (!expanded) checkOverflow()"
                 class="bg-white p-4 sm:p-6 rounded-2xl border border-slate-200 space-y-3">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h2 class="text-sm sm:text-base font-bold text-slate-900">Catatan Evaluasi Esai</h2>
                    <span class="text-xs text-slate-500">{{ count($essayEvaluations) }} soal</span>
                </div>

                <div class="relative">
                    <div x-ref="essayList"
                         :class="expanded ? 'max-h-[420px] overflow-y-auto pr-1.5' : 'max-h-64 overflow-hidden'"
                         class="divide-y divide-slate-100 transition-all duration-200">
                        @foreach($essayEvaluations as $idx => $essay)
                            <div class="py-3.5 first:pt-0 last:pb-0 space-y-2">
                                <div class="flex items-center justify-between gap-3">
                                    <p class="text-xs sm:text-sm font-semibold text-slate-900">
                                        Esai {{ $idx + 1 }}
                                    </p>

                                    @if($essay['is_pending'])
                                        <span class="shrink-0 px-2 py-0.5 rounded-md bg-amber-50 text-amber-700 border border-amber-200 text-xs font-medium">
                                            Pending
                                        </span>
                                    @else
                                        <span class="shrink-0 text-xs sm:text-sm font-bold text-slate-800 tabular-nums">
                                            {{ $essay['score_given'] }}/{{ $essay['max_points'] }}
                                        </span>
                                    @endif
                                </div>

                                @if($essay['feedback'])
                                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed pl-3 border-l-2 {{ $essay['is_pending'] ? 'border-amber-400' : 'border-violet-500' }}">
                                        <span class="font-semibold text-slate-800">{{ $essay['is_pending'] ? 'Status:' : 'Catatan:' }}</span>
                                        {{ $essay['feedback'] }}
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <div x-show="hasOverflow && !expanded"
                         class="pointer-events-none absolute inset-x-0 bottom-0 h-12 bg-gradient-to-t from-white via-white/85 to-transparent"></div>
                </div>

                <div x-show="hasOverflow || expanded" x-cloak class="pt-2 border-t border-slate-100 flex justify-center">
                    <button type="button"
                            @click="expanded = !expanded"
                            class="inline-flex items-center gap-1.5 text-xs font-semibold text-violet-700 hover:text-violet-900 py-1 px-3 rounded-lg hover:bg-violet-50 transition cursor-pointer">
                        <span x-text="expanded ? 'Sembunyikan' : 'Lihat lebih lanjut (' + {{ count($essayEvaluations) }} + ' esai)'"></span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200"
                             :class="expanded ? 'rotate-180' : ''"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                </div>
            </div>
        @endif
    @endif

    @php
        $passedQuiz = $hasNoQuestions || ($lastAttempt && ($lastAttempt->is_passed || $lastAttempt->score >= ($quiz->passing_score ?? 70)) && !$hasPendingEssay);
    @endphp

    <div class="fixed sm:static bottom-0 inset-x-0 z-30 bg-white sm:bg-transparent border-t sm:border-t-0 border-slate-200 p-3 sm:p-0">
        @if(($cooldownSeconds ?? 0) > 0)
            <button type="button" 
                    disabled 
                    class="w-full py-3 px-4 bg-slate-100 text-slate-400 font-semibold text-sm rounded-xl border border-slate-200 cursor-not-allowed">
                Tunggu {{ sprintf('%02d:%02d', floor($cooldownSeconds / 60), $cooldownSeconds % 60) }}
            </button>
        @elseif($passedQuiz && $isLastModuleItem)
            <a href="{{ route('siswa.dashboard') }}" 
               class="w-full py-3 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm rounded-xl transition flex items-center justify-center gap-2">
                <span>Selesai & Kembali ke Dashboard</span>
            </a>
        @elseif($passedQuiz)
            <button type="button" 
                    wire:click="goToNextItem"
                    wire:loading.attr="disabled"
                    wire:target="goToNextItem"
                    class="w-full py-3 px-4 bg-violet-600 hover:bg-violet-700 text-white font-semibold text-sm rounded-xl transition cursor-pointer flex items-center justify-center gap-2">
                <svg wire:loading wire:target="goToNextItem" class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Lanjut ke Materi Berikutnya</span>
            </button>
        @else
            <button type="button" 
                    wire:click="startQuizRedirect" 
                    wire:loading.attr="disabled"
                    wire:target="startQuizRedirect"
                    class="w-full py-3 px-4 bg-violet-600 hover:bg-violet-700 text-white font-semibold text-sm rounded-xl transition cursor-pointer flex items-center justify-center gap-2">
                <svg wire:loading wire:target="startQuizRedirect" class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>{{ $lastAttempt && !$passedQuiz && !$hasPendingEssay ? 'Ulangi Kuis' : 'Mulai Kerjakan Kuis' }}</span>
            </button>
        @endif
    </div>
</div>