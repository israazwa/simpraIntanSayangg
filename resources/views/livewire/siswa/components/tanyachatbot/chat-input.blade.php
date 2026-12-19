<form wire:submit.prevent="sendMessage" class="p-4 bg-white border-t border-slate-200 flex items-center gap-2.5">
    <input
        type="text"
        wire:model="messageInput"
        placeholder="Tanyakan alasan jawaban salah atau cara memperbaiki kekurangan..."
        class="flex-1 px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs text-slate-800 focus:bg-white focus:border-indigo-600 focus:outline-none transition"
        @disabled($isSending)
    >
    <button
        type="submit"
        wire:loading.attr="disabled"
        class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 disabled:opacity-60 text-white text-xs font-bold rounded-2xl transition cursor-pointer shrink-0"
    >
        Kirim
    </button>
</form>