<div
    x-data
    x-on:chat-updated.window="$nextTick(() => { $el.scrollTop = $el.scrollHeight })"
    x-init="$el.scrollTop = $el.scrollHeight"
    class="flex-1 overflow-y-auto p-5 space-y-4 bg-slate-50/40"
>
    @forelse($messages as $msg)
        <div class="flex {{ $msg->role === 'user' ? 'justify-end' : 'justify-start' }}">
            @if($msg->role === 'user')
                <div class="max-w-[80%] rounded-2xl rounded-br-sm px-4 py-1 text-xs leading-relaxed whitespace-pre-line shadow-xs bg-indigo-600 text-white">
                    {{ $msg->content }}
                    <div class="text-[10px] opacity-60 text-right">
                        {{ $msg->created_at?->format('H:i') }}
                    </div>
                </div>
            @else
                <div class="max-w-[85%] rounded-2xl rounded-bl-sm px-4 py-3 text-xs leading-relaxed shadow-xs bg-white border border-slate-200 text-slate-800 overflow-x-auto">
                    <div class="space-y-2
                        [&_p]:leading-relaxed [&_p]:mb-2 [&_p:last-child]:mb-0
                        [&_strong]:font-bold [&_strong]:text-slate-900
                        [&_h1]:text-sm [&_h1]:font-extrabold [&_h1]:text-slate-900 [&_h1]:mt-3 [&_h1]:mb-1.5
                        [&_h2]:text-xs [&_h2]:font-extrabold [&_h2]:text-slate-900 [&_h2]:mt-3 [&_h2]:mb-1.5
                        [&_h3]:text-xs [&_h3]:font-bold [&_h3]:text-slate-900 [&_h3]:mt-2.5 [&_h3]:mb-1
                        [&_ul]:list-disc [&_ul]:pl-5 [&_ul]:space-y-1 [&_ul]:my-2
                        [&_ol]:list-decimal [&_ol]:pl-5 [&_ol]:space-y-1 [&_ol]:my-2
                        [&_blockquote]:border-l-4 [&_blockquote]:border-indigo-300 [&_blockquote]:pl-3 [&_blockquote]:py-1 [&_blockquote]:my-2 [&_blockquote]:text-slate-600 [&_blockquote]:bg-slate-50
                        [&_code]:bg-slate-100 [&_code]:text-pink-600 [&_code]:px-1.5 [&_code]:py-0.5 [&_code]:rounded-md [&_code]:font-mono [&_code]:text-[11px]
                        [&_pre]:bg-slate-900 [&_pre]:text-slate-100 [&_pre]:p-3 [&_pre]:rounded-xl [&_pre]:overflow-x-auto [&_pre]:my-2
                        [&_pre_code]:bg-transparent [&_pre_code]:text-slate-100 [&_pre_code]:p-0
                        [&_table]:w-full [&_table]:border-collapse [&_table]:my-2 [&_table]:text-left [&_table]:text-[11px]
                        [&_thead]:bg-slate-100
                        [&_th]:border [&_th]:border-slate-300 [&_th]:px-2.5 [&_th]:py-1.5 [&_th]:font-bold [&_th]:text-slate-900
                        [&_td]:border [&_td]:border-slate-200 [&_td]:px-2.5 [&_td]:py-1.5 [&_td]:align-top">
                        {!! \Illuminate\Support\Str::markdown($msg->content, [
                            'html_input' => 'strip',
                            'allow_unsafe_links' => false,
                        ]) !!}
                    </div>
                    <div class="text-[10px] mt-2 opacity-60 text-left">
                        {{ $msg->created_at?->format('H:i') }}
                    </div>
                </div>
            @endif
        </div>
    @empty
        <div class="h-full flex flex-col items-center justify-center text-center text-slate-400 space-y-2 py-12">
            <p class="text-sm font-bold text-slate-600">Mulai Diskusi dengan Chatbot</p>
            <p class="text-xs max-w-sm">Pilih pertanyaan cepat di atas atau ketik pertanyaanmu tentang umpan balik AI maupun kekurangan evaluasi di bawah.</p>
        </div>
    @endforelse

    <div wire:loading wire:target="sendMessage,sendQuickPrompt" class="flex justify-start">
        <div class="bg-white border border-slate-200 rounded-2xl px-4 py-3 text-xs text-slate-500 flex items-center gap-2">
            <svg class="w-3.5 h-3.5 animate-spin text-indigo-600" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
            <span>AI sedang menyusun jawaban...</span>
        </div>
    </div>
</div>