<div>
    @if($isOpen && $session)
        <div class="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-xs flex items-center justify-center p-4">
            <div style="height: 85vh; max-height: 700px;"
                 class="bg-white w-full max-w-3xl rounded-3xl border-2 border-slate-300 shadow-2xl overflow-hidden flex flex-col">
                <div class="px-6 py-4 bg-slate-100 border-b border-slate-300 flex items-center justify-between gap-3 shrink-0">
                    <div class="min-w-0">
                        <span class="text-[10px] font-black uppercase tracking-wider text-indigo-700">
                            Transkrip Percakapan Mahasiswa
                        </span>
                        <h3 class="text-sm font-black text-slate-900 truncate">
                            {{ $session->user?->name ?? 'User' }} ({{ $session->user?->nim ?: $session->user?->email }})
                        </h3>
                    </div>

                    <button type="button"
                            wire:click="close"
                            wire:loading.attr="disabled"
                            wire:target="close"
                            style="background-color: #334155; color: #ffffff;"
                            class="px-4 py-2 rounded-xl text-xs font-extrabold hover:opacity-90 transition active:scale-95 cursor-pointer shrink-0">
                        Tutup
                    </button>
                </div>

                <div style="flex: 1 1 0%; min-height: 0; overflow-y: auto;" class="p-5 space-y-3.5 bg-slate-50">
                    @foreach($session->messages as $msg)
                        @php
                            $isUser = $msg->role === 'user';
                            $rawContent = (string) ($msg->content ?? '');
                            $renderedHtml = '';

                            if (!$isUser) {
                                $normalized = preg_replace('/([^\r\n\|])\s*(\|[^\r\n]+\|\s*\r?\n\s*\|[\s:\-\|]+\|)/', "$1\n\n$2", $rawContent);
                                $renderedHtml = \Illuminate\Support\Str::markdown($normalized, [
                                    'html_input' => 'strip',
                                    'allow_unsafe_links' => false,
                                ]);
                                $renderedHtml = preg_replace(
                                    '/<table\b[^>]*>(.*?)<\/table>/is',
                                    '<div class="transcript-table-scroll"><table>$1</table></div>',
                                    $renderedHtml
                                );
                            }
                        @endphp

                        <div class="flex flex-col {{ $isUser ? 'items-end' : 'items-start' }}">
                            <div style="max-width: {{ $isUser ? '82%' : '90%' }};"
                                 class="p-3.5 rounded-2xl text-xs leading-relaxed shadow-2xs {{ $isUser ? 'bg-indigo-600 text-white rounded-br-sm whitespace-pre-wrap' : 'bg-white text-slate-800 border border-slate-200 rounded-bl-sm transcript-markdown-body' }}">
                                @if($isUser)
                                    {{ $rawContent }}
                                @else
                                    {!! $renderedHtml !!}
                                @endif
                            </div>

                            <div class="flex flex-wrap items-center gap-1.5 mt-1 px-1 text-[10px] text-slate-500">
                                <span class="font-bold">{{ $isUser ? 'Mahasiswa' : ($msg->model_name ?: 'Assistant') }}</span>
                                <span>&bull; {{ $msg->created_at?->format('d/m/Y H:i:s') }}</span>
                                @if($msg->topic_tag)
                                    <span class="px-1.5 py-0.2 rounded bg-indigo-100 text-indigo-800 font-bold">{{ $msg->topic_tag }}</span>
                                @endif
                                @if($msg->is_quick_prompt)
                                    <span class="px-1.5 py-0.2 rounded bg-purple-100 text-purple-800 font-bold">Quick Prompt</span>
                                @endif
                                @if($msg->is_out_of_scope)
                                    <span class="px-1.5 py-0.2 rounded bg-amber-100 text-amber-800 font-bold">Out of Scope</span>
                                @endif
                                @if($msg->is_error)
                                    <span class="px-1.5 py-0.2 rounded bg-rose-100 text-rose-800 font-bold">Error</span>
                                @endif
                                @if(!$isUser && $msg->response_time_ms)
                                    <span class="font-mono">({{ $msg->response_time_ms }} ms)</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <style>
                .transcript-markdown-body {
                    overflow-wrap: break-word;
                    word-break: normal;
                }
                .transcript-markdown-body p {
                    margin-bottom: 0.5rem;
                }
                .transcript-markdown-body p:last-child {
                    margin-bottom: 0;
                }
                .transcript-markdown-body strong,
                .transcript-markdown-body b {
                    font-weight: 800;
                    color: #0F172A;
                }
                .transcript-markdown-body ul {
                    list-style-type: disc;
                    padding-left: 1.25rem;
                    margin: 0.4rem 0;
                }
                .transcript-markdown-body ol {
                    list-style-type: decimal;
                    padding-left: 1.25rem;
                    margin: 0.4rem 0;
                }
                .transcript-markdown-body li {
                    margin-bottom: 0.25rem;
                }
                .transcript-markdown-body h1,
                .transcript-markdown-body h2,
                .transcript-markdown-body h3,
                .transcript-markdown-body h4 {
                    font-weight: 800;
                    color: #0F172A;
                    margin-top: 0.5rem;
                    margin-bottom: 0.3rem;
                }
                .transcript-markdown-body code {
                    background-color: #EEF2FF;
                    color: #4338CA;
                    padding: 0.1rem 0.35rem;
                    border-radius: 0.35rem;
                    font-size: 0.7rem;
                }
                .transcript-markdown-body pre {
                    background-color: #0F172A;
                    color: #F8FAFC;
                    padding: 0.65rem;
                    border-radius: 0.65rem;
                    overflow-x: auto;
                    margin: 0.5rem 0;
                }
                .transcript-markdown-body pre code {
                    background-color: transparent;
                    color: inherit;
                    padding: 0;
                }
                .transcript-markdown-body blockquote {
                    border-left: 3px solid #4F46E5;
                    padding-left: 0.7rem;
                    color: #475569;
                    margin: 0.4rem 0;
                }
                .transcript-table-scroll {
                    width: 100%;
                    max-width: 100%;
                    overflow-x: auto;
                    -webkit-overflow-scrolling: touch;
                    margin: 0.55rem 0;
                    border: 1px solid #CBD5E1;
                    border-radius: 0.75rem;
                    background-color: #FFFFFF;
                }
                .transcript-table-scroll::-webkit-scrollbar {
                    height: 6px;
                }
                .transcript-table-scroll::-webkit-scrollbar-track {
                    background: #F1F5F9;
                    border-radius: 0 0 0.75rem 0.75rem;
                }
                .transcript-table-scroll::-webkit-scrollbar-thumb {
                    background: #94A3B8;
                    border-radius: 9999px;
                }
                .transcript-table-scroll table {
                    width: max-content;
                    min-width: 100%;
                    border-collapse: collapse;
                    font-size: 0.72rem;
                    line-height: 1.45;
                    text-align: left;
                }
                .transcript-table-scroll thead th {
                    background-color: #EEF2FF;
                    color: #1E1B4B;
                    font-weight: 800;
                    padding: 0.5rem 0.75rem;
                    border-bottom: 1px solid #CBD5E1;
                    border-right: 1px solid #E2E8F0;
                    white-space: nowrap;
                }
                .transcript-table-scroll tbody td {
                    padding: 0.5rem 0.75rem;
                    color: #334155;
                    border-bottom: 1px solid #E2E8F0;
                    border-right: 1px solid #F1F5F9;
                    vertical-align: top;
                    min-width: 140px;
                    max-width: 320px;
                    white-space: normal;
                }
                .transcript-table-scroll tbody tr:nth-child(even) {
                    background-color: #F8FAFC;
                }
                .transcript-table-scroll tbody tr:last-child td {
                    border-bottom: none;
                }
                .transcript-table-scroll th:last-child,
                .transcript-table-scroll td:last-child {
                    border-right: none;
                }
            </style>
        </div>
    @endif
</div>