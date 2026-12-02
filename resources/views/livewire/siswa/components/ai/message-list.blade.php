<div id="ai-chat-container"
     style="flex: 1 1 0%; height: 100%; width: 100%; overflow-y: auto; overflow-x: hidden; background-color: #F8F5FF;"
     class="p-3.5 space-y-3"
     x-data="{
        scrollToBottom() {
            this.$nextTick(() => {
                const el = this.$el;
                if (!el) return;
                el.scrollTop = el.scrollHeight;
                requestAnimationFrame(() => {
                    el.scrollTop = el.scrollHeight;
                });
            });
        }
     }"
     x-init="
        scrollToBottom();
        const observer = new MutationObserver(() => scrollToBottom());
        observer.observe($el, { childList: true, subtree: true });
     "
     @scroll-ai-chat.window="scrollToBottom()"
     @ai-modal-opened.window="setTimeout(() => scrollToBottom(), 60)">

    @if($isResumed && count($messages) > 1)
        <div class="flex justify-center">
            <span style="background-color: #EDE9FE; color: #6D28D9;"
                  class="px-2.5 py-0.5 rounded-full text-[10px] font-bold">
                Melanjutkan percakapan terakhir
            </span>
        </div>
    @endif

    @foreach($messages as $msg)
        @php
            $isUser = ($msg['role'] ?? '') === 'user';
            $rawContent = $msg['content'] ?? '';
            $renderedHtml = '';

            if (!$isUser) {
                $renderedHtml = \Illuminate\Support\Str::markdown($rawContent, [
                    'html_input' => 'strip',
                    'allow_unsafe_links' => false,
                ]);
                $renderedHtml = preg_replace(
                    '/<table\b[^>]*>(.*?)<\/table>/is',
                    '<div class="ai-table-scroll"><table>$1</table></div>',
                    $renderedHtml
                );
            }
        @endphp

        <div wire:key="{{ $msg['id'] ?? $loop->index }}"
             class="w-full flex flex-col {{ $isUser ? 'items-end' : 'items-start' }}">
            
            <div style="max-width: {{ $isUser ? '84%' : '90%' }}; {{ $isUser ? 'overflow-wrap: anywhere; word-break: break-word; background-color: #3B5BDB; color: #FFFFFF;' : 'background-color: #FFFFFF; color: #1E1B4B; border: 1px solid #D9E2F2;' }}"
                 class="px-3.5 py-2.5 rounded-2xl text-xs leading-relaxed shadow-xs {{ $isUser ? 'rounded-br-sm' : 'rounded-bl-sm ai-markdown-body' }}">
                @if($isUser)
                    {!! nl2br(e($rawContent)) !!}
                @else
                    {!! $renderedHtml !!}
                @endif
            </div>

            <span class="text-[10px] text-slate-400 mt-1 px-1">
                {{ $isUser ? 'Kamu' : 'SIMPRA Assistant' }} • {{ $msg['time'] ?? '' }}
            </span>
        </div>
    @endforeach

    @if($isTyping)
        <div class="w-full flex items-start">
            <div style="background-color: #FFFFFF; border: 1px solid #D9E2F2;"
                 class="px-3.5 py-2.5 rounded-2xl rounded-bl-sm shadow-xs flex items-center gap-1.5">
                <span style="background-color: #8B5CF6; animation-delay: 0ms;" class="w-1.5 h-1.5 rounded-full animate-bounce"></span>
                <span style="background-color: #8B5CF6; animation-delay: 150ms;" class="w-1.5 h-1.5 rounded-full animate-bounce"></span>
                <span style="background-color: #8B5CF6; animation-delay: 300ms;" class="w-1.5 h-1.5 rounded-full animate-bounce"></span>
            </div>
        </div>
    @endif

    <div id="ai-chat-bottom" class="h-px w-full shrink-0"></div>

    <style>
        .ai-markdown-body {
            overflow-wrap: break-word;
            word-break: normal;
        }
        .ai-markdown-body p {
            margin-bottom: 0.45rem;
        }
        .ai-markdown-body p:last-child {
            margin-bottom: 0;
        }
        .ai-markdown-body strong, .ai-markdown-body b {
            font-weight: 700;
            color: #1E1B4B;
        }
        .ai-markdown-body ul {
            list-style-type: disc;
            padding-left: 1.15rem;
            margin: 0.35rem 0;
        }
        .ai-markdown-body ol {
            list-style-type: decimal;
            padding-left: 1.15rem;
            margin: 0.35rem 0;
        }
        .ai-markdown-body li {
            margin-bottom: 0.2rem;
        }
        .ai-markdown-body code {
            background-color: #F3E8FF;
            color: #6D28D9;
            padding: 0.1rem 0.3rem;
            border-radius: 0.35rem;
            font-size: 0.7rem;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        }
        .ai-markdown-body pre {
            background-color: #1E1B4B;
            color: #F8FAFC;
            padding: 0.6rem;
            border-radius: 0.65rem;
            overflow-x: auto;
            margin: 0.45rem 0;
            font-size: 0.7rem;
        }
        .ai-markdown-body pre code {
            background-color: transparent;
            color: inherit;
            padding: 0;
        }
        .ai-markdown-body h1, .ai-markdown-body h2, .ai-markdown-body h3, .ai-markdown-body h4 {
            font-weight: 800;
            color: #1E1B4B;
            margin-top: 0.5rem;
            margin-bottom: 0.25rem;
        }
        .ai-markdown-body blockquote {
            border-left: 3px solid #8B5CF6;
            padding-left: 0.6rem;
            color: #475569;
            margin: 0.35rem 0;
        }
        .ai-table-scroll {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            margin: 0.5rem 0;
            border: 1px solid #D9E2F2;
            border-radius: 0.65rem;
            background-color: #FFFFFF;
        }
        .ai-table-scroll::-webkit-scrollbar {
            height: 6px;
        }
        .ai-table-scroll::-webkit-scrollbar-track {
            background: #F1F5F9;
            border-radius: 0 0 0.65rem 0.65rem;
        }
        .ai-table-scroll::-webkit-scrollbar-thumb {
            background: #C4B5FD;
            border-radius: 9999px;
        }
        .ai-table-scroll::-webkit-scrollbar-thumb:hover {
            background: #8B5CF6;
        }
        .ai-table-scroll table {
            width: max-content;
            min-width: 100%;
            border-collapse: collapse;
            font-size: 0.7rem;
            line-height: 1.4;
            text-align: left;
        }
        .ai-table-scroll thead th {
            background-color: #EDE9FE;
            color: #1E1B4B;
            font-weight: 800;
            padding: 0.45rem 0.65rem;
            border-bottom: 1px solid #D9E2F2;
            border-right: 1px solid #E2E8F0;
            white-space: nowrap;
        }
        .ai-table-scroll tbody td {
            padding: 0.45rem 0.65rem;
            color: #334155;
            border-bottom: 1px solid #F1F5F9;
            border-right: 1px solid #F1F5F9;
            vertical-align: top;
            min-width: 110px;
            max-width: 220px;
            white-space: normal;
            word-break: normal;
        }
        .ai-table-scroll tbody tr:nth-child(even) {
            background-color: #FAF8FF;
        }
        .ai-table-scroll tbody tr:last-child td {
            border-bottom: none;
        }
        .ai-table-scroll th:last-child,
        .ai-table-scroll td:last-child {
            border-right: none;
        }
    </style>
</div>