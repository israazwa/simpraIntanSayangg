<div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs h-full flex flex-col justify-between space-y-4">
    <div class="space-y-2">
        <h2 class="text-base font-extrabold text-[#1E1B4B]">Umpan Balik AI</h2>
        <p class="text-xs text-slate-500 leading-relaxed max-w-3xl">
            {{ $umpanBalik }}
        </p>
    </div>

    <div>
        <a href="{{ route('siswa.tanya-chatbot', [
                'type' => $contextType ?? 'quiz',
                'id' => $contextId ?? null,
                'prompt' => 'Tolong jelaskan maksud dari umpan balik ini dan bagaimana cara memperbaikinya: ' . $umpanBalik,
           ]) }}"
           class="px-5 py-2 border border-[#EC4899] text-[#EC4899] hover:bg-pink-50 font-bold text-xs rounded-2xl transition cursor-pointer inline-flex items-center justify-center">
            Tanya Chatbot
        </a>
    </div>
</div>