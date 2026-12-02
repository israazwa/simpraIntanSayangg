<div style="border-top: 1px solid #D9E2F2;" class="bg-white p-3 space-y-2 shrink-0">
    <!-- Quick Prompts -->
    <div class="flex items-center gap-1.5 overflow-x-auto pb-1">
        @foreach($quickPrompts as $prompt)
            <button type="button"
                    wire:click="selectQuickPrompt('{{ $prompt }}')"
                    @disabled($disabled)
                    style="background-color: #F3E8FF; color: #8B5CF6; border: 1px solid #E5DBFC;"
                    class="shrink-0 px-2.5 py-1 rounded-full hover:opacity-85 text-[10px] font-bold transition cursor-pointer disabled:opacity-50">
                {{ $prompt }}
            </button>
        @endforeach
    </div>

    <!-- Form Input -->
    <form wire:submit="send" class="flex items-end gap-2">
        <textarea wire:model="messageText"
                  rows="1"
                  placeholder="Tulis pertanyaanmu di sini..."
                  @disabled($disabled)
                  x-data
                  @keydown.enter.prevent="if (!$event.shiftKey) { $wire.send(); }"
                  style="background-color: #F8F5FF; border: 1px solid #D9E2F2; color: #1E1B4B;"
                  class="flex-1 resize-none rounded-2xl px-3.5 py-2 text-xs placeholder-slate-400 focus:bg-white focus:outline-none transition max-h-24 disabled:opacity-60"></textarea>

        <button type="submit"
                @disabled($disabled)
                style="background-color: #3B5BDB;"
                class="p-2.5 rounded-2xl hover:opacity-90 disabled:opacity-40 text-white shadow-xs transition cursor-pointer shrink-0 flex items-center justify-center">
            <svg class="w-4 h-4 translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/>
            </svg>
        </button>
    </form>
</div>