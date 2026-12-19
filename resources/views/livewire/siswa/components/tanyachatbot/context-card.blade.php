<div class="bg-indigo-50/60 border border-indigo-200/70 rounded-3xl p-5 space-y-2.5">
    <div class="flex items-center justify-between gap-2">
        <span class="text-xs font-extrabold text-indigo-900 uppercase tracking-wide">
            {{ $contextType === 'practical' ? 'Konteks Evaluasi Praktik' : 'Konteks Umpan Balik AI' }}
        </span>
        <span class="text-[11px] font-semibold text-indigo-600">{{ $contextTitle }}</span>
    </div>

    @if($contextSummary)
        <p class="text-xs font-semibold text-slate-800 bg-white/80 p-3 rounded-2xl border border-indigo-100">
            {{ $contextSummary }}
        </p>
    @endif

    @if($contextFeedback)
        <div class="text-xs text-slate-700 bg-white/80 p-3 rounded-2xl border border-indigo-100 whitespace-pre-line leading-relaxed">
            {{ $contextFeedback }}
        </div>
    @endif
</div>