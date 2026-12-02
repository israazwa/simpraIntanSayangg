<div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="space-y-1">
        <h2 class="text-base font-extrabold text-[#1E1B4B]">Rekomendasi Latihan Berikutnya</h2>
        <p class="text-xs text-slate-500 font-medium">
            {{ $rekomendasi }}
        </p>
    </div>

    <button type="button" 
            wire:click="$dispatch('start-practice')" 
            class="px-6 py-3 bg-[#7C3AED] hover:bg-[#6D28D9] text-white font-bold text-xs rounded-2xl shadow-xs transition cursor-pointer shrink-0">
        Mulai Latihan
    </button>
</div>