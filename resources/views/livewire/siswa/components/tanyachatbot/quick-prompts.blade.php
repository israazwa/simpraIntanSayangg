@php
    $prompts = $contextType === 'practical'
        ? [
            'Jelaskan kekurangan saya pada praktik ini dan cara memperbaikinya.',
            'Berikan langkah latihan praktis agar nilai saya meningkat.',
            'Apa konsep utama yang masih perlu saya kuasai dari saran dosen?',
        ]
        : [
            'Mengapa jawaban pilihan ganda saya belum tepat?',
            'Jelaskan konsep dasar soal ini dengan bahasa yang mudah dipahami.',
            'Berikan contoh analogi supaya saya tidak salah lagi.',
        ];
@endphp

<div class="flex flex-wrap gap-2">
    @foreach($prompts as $prompt)
        <button
            type="button"
            wire:click="sendQuickPrompt(@js($prompt))"
            class="px-3.5 py-2 bg-white hover:bg-indigo-50 border border-slate-200 hover:border-indigo-300 text-slate-700 hover:text-indigo-700 text-xs font-semibold rounded-2xl transition cursor-pointer"
        >
            {{ $prompt }}
        </button>
    @endforeach
</div>