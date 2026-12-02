<div class="bg-purple-700 px-4 py-3 text-white flex items-center justify-between shrink-0">
    <div class="flex items-center gap-2.5">
        <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0">
            <img src="{{ asset('logo.png') }}" 
                 alt="SIMPRA Logo" 
                 class="w-10 h-10 rounded-lg object-cover shadow-xs" />
        </div>
        <div>
            <h3 class="text-xs font-extrabold leading-tight flex items-center gap-1.5 text-white">
                <span>SIMPRA Assistant</span>
                <span class="inline-block w-2 h-2 rounded-full bg-emerald-400"></span>
            </h3>
            <p class="text-[10px] text-white/85 font-medium">
                {{ $hasHistory ? 'Riwayat Sesi Terakhir Dimuat' : 'Asisten Belajar Real-Time' }}
            </p>
        </div>
    </div>

    <div class="flex items-center gap-1">
        <button type="button"
                wire:click="resetConversation"
                wire:loading.attr="disabled"
                wire:target="resetConversation"
                title="Mulai Percakapan Baru"
                class="p-1.5 rounded-lg text-white/85 hover:text-white hover:bg-white/15 transition active:scale-95 cursor-pointer disabled:opacity-50">
            <svg wire:loading.remove wire:target="resetConversation" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/>
            </svg>
            <svg wire:loading wire:target="resetConversation" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
            </svg>
        </button>

        <button type="button"
                wire:click="close"
                title="Tutup"
                class="p-1.5 rounded-lg text-white/85 hover:text-white hover:bg-white/15 transition active:scale-95 cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
</div>