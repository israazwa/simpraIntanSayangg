<div class="space-y-4">
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Total Sesi Chat</span>
            <p class="text-xl font-black text-slate-900 mt-1">{{ number_format($totalSessions) }}</p>
            <span class="text-[11px] font-semibold text-indigo-600">{{ number_format($activeStudents) }} mahasiswa aktif</span>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Total Pertanyaan</span>
            <p class="text-xl font-black text-slate-900 mt-1">{{ number_format($totalUserPrompts) }}</p>
            <span class="text-[11px] font-semibold text-slate-500">Prompt dari siswa</span>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Di Luar Konteks</span>
            <p class="text-xl font-black text-amber-600 mt-1">{{ number_format($outOfScopeCount) }}</p>
            <span class="text-[11px] font-semibold text-slate-500">Ditolak guard instruksi</span>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Rata-Rata Latensi</span>
            <p class="text-xl font-black text-slate-900 mt-1">{{ number_format($avgLatencyMs) }} <span class="text-xs font-bold">ms</span></p>
            <span class="text-[11px] font-semibold text-emerald-600">Kecepatan respons AI</span>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs col-span-2 lg:col-span-1">
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Error API / Model</span>
            <p class="text-xl font-black {{ $errorCount > 0 ? 'text-rose-600' : 'text-slate-900' }} mt-1">{{ number_format($errorCount) }}</p>
            <span class="text-[11px] font-semibold text-slate-500">Kegagalan respons</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <h3 class="text-xs font-black uppercase tracking-wider text-slate-800 mb-3">Tren Topik Materi Paling Banyak Ditanyakan</h3>
            @if($topTopics->isNotEmpty())
                @php $maxTopic = max(1, (int) $topTopics->max('total')); @endphp
                <div class="space-y-2.5">
                    @foreach($topTopics as $t)
                        @php $pct = round(($t->total / $maxTopic) * 100); @endphp
                        <div>
                            <div class="flex items-center justify-between text-xs font-bold mb-1">
                                <span class="text-slate-800">{{ $t->topic_tag }}</span>
                                <span class="text-indigo-700 font-mono">{{ $t->total }}x</span>
                            </div>
                            <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                <div style="width: {{ $pct }}%; background-color: #4F46E5;" class="h-full rounded-full"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-slate-400 italic">Belum ada data topik pada rentang waktu ini.</p>
            @endif
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <h3 class="text-xs font-black uppercase tracking-wider text-slate-800 mb-3">Performa Model AI Terpakai</h3>
            @if($modelUsage->isNotEmpty())
                <div class="space-y-2.5">
                    @foreach($modelUsage as $m)
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <p class="text-xs font-extrabold text-slate-900 truncate">{{ $m->model_name }}</p>
                                <span class="text-[10px] font-bold uppercase text-indigo-600">{{ $m->provider ?: 'custom' }}</span>
                            </div>
                            <div class="flex items-center gap-3 text-right shrink-0">
                                <div>
                                    <span class="block text-[10px] text-slate-400 font-bold">Respons</span>
                                    <span class="text-xs font-black text-slate-800">{{ $m->total }}</span>
                                </div>
                                <div>
                                    <span class="block text-[10px] text-slate-400 font-bold">Latensi</span>
                                    <span class="text-xs font-black text-slate-800">{{ $m->avg_ms }} ms</span>
                                </div>
                                <div>
                                    <span class="block text-[10px] text-slate-400 font-bold">Error</span>
                                    <span class="text-xs font-black {{ $m->errors > 0 ? 'text-rose-600' : 'text-emerald-600' }}">{{ $m->errors }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-slate-400 italic">Belum ada log penggunaan model AI.</p>
            @endif
        </div>
    </div>
</div>