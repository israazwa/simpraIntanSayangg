<div class="flex items-center justify-between gap-4 bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm">
    <div class="flex items-center gap-3">
        <a href="{{ url()->previous() }}" class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
        </a>
        <div>
            <h1 class="text-base sm:text-lg font-extrabold text-slate-900">{{ $title }}</h1>
            <p class="text-xs text-slate-500">Diskusikan umpan balik AI, kesalahan kuis, dan kekurangan praktik secara mendalam.</p>
        </div>
    </div>
    <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-600 shrink-0">
        Asisten AI
    </span>
</div>