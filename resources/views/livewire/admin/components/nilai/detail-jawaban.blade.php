<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-base font-extrabold text-[#1E1B4B]">{{ $attempt->user->name ?? 'User' }} ({{ $attempt->user->email ?? '-' }})</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kuis: {{ $attempt->quiz->title }} | Kelas: {{ $attempt->quiz->class->name ?? '-' }}</p>
        </div>
        <div class="px-4 py-2 bg-violet-50 border border-violet-200/60 rounded-2xl text-right">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Total Skor</span>
            <span class="text-xl font-extrabold text-violet-700 font-mono">{{ $attempt->score }} / 100</span>
        </div>
    </div>

    <div class="space-y-4">
        @forelse($attempt->answers as $index => $answer)
            @php
                $question = $answer->question;
                $isCorrect = $answer->score_given > 0;
            @endphp
            <div class="bg-white p-6 rounded-3xl border {{ $isCorrect ? 'border-emerald-200/80' : 'border-rose-200/80' }} shadow-2xs space-y-3">
                <div class="flex items-start justify-between gap-4">
                    <h3 class="text-xs font-bold text-slate-900 leading-relaxed">
                        <span class="text-violet-600 font-extrabold mr-1">Soal #{{ $index + 1 }}:</span>
                        {{ $question->question_text ?? 'Pertanyaan tidak ditemukan' }}
                    </h3>
                    <div class="flex items-center gap-2 shrink-0">
                        <span class="px-2 py-0.5 rounded-md font-mono text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                            Skor: {{ $answer->score_given }}
                        </span>
                        @if($isCorrect)
                            <span class="px-2.5 py-1 rounded-xl text-[10px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                BENAR
                            </span>
                        @else
                            <span class="px-2.5 py-1 rounded-xl text-[10px] font-extrabold bg-rose-50 text-rose-700 border border-rose-200">
                                SALAH / PARSIAL
                            </span>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 text-xs">
                    <div class="p-3 rounded-2xl {{ $isCorrect ? 'bg-emerald-50/50 border border-emerald-100 text-emerald-900' : 'bg-rose-50/50 border border-rose-100 text-rose-900' }}">
                        <span class="text-[10px] font-bold uppercase tracking-wider block opacity-70">Jawaban User:</span>
                        <p class="font-semibold mt-0.5">{{ $answer->answer_text ?? '-' }}</p>
                    </div>

                    <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200/80 text-slate-800">
                        <span class="text-[10px] font-bold uppercase tracking-wider block text-slate-400">Kunci Jawaban / Referensi:</span>
                        <p class="font-semibold mt-0.5 text-slate-900">
                            @if($question && $question->isMultipleChoice())
                                {{ $question->options->where('is_correct', true)->pluck('option_text')->first() ?? $question->correct_answer }}
                            @else
                                {{ $question->correct_answer ?? '-' }}
                            @endif
                        </p>
                    </div>
                </div>

                @if(!empty($answer->feedback))
                    <div class="p-3 bg-violet-50/60 border border-violet-100 rounded-2xl text-xs space-y-1">
                        <span class="text-[10px] font-extrabold text-violet-800 uppercase tracking-wider block">Feedback / Evaluasi AI:</span>
                        <p class="text-violet-900 text-[11px] leading-relaxed">{{ $answer->feedback }}</p>
                    </div>
                @endif
            </div>
        @empty
            <div class="p-8 text-center text-slate-400 font-semibold text-xs bg-white rounded-3xl border border-slate-200/80">
                Belum ada rincian jawaban pada pengerjaan kuis ini.
            </div>
        @endforelse
    </div>
</div>