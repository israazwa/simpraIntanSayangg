<div class="max-w-5xl mx-auto p-4 sm:p-6 space-y-5 font-sans">
    @include('livewire.siswa.components.tanyachatbot.header', [
        'title' => $contextTitle ?: 'Tanya Chatbot AI',
    ])

    @if($contextSummary || $contextFeedback)
        @include('livewire.siswa.components.tanyachatbot.context-card', [
            'contextType' => $contextType,
            'contextTitle' => $contextTitle,
            'contextSummary' => $contextSummary,
            'contextFeedback' => $contextFeedback,
        ])
    @endif

    @include('livewire.siswa.components.tanyachatbot.quick-prompts', [
        'contextType' => $contextType,
    ])

    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col h-[520px]">
        @include('livewire.siswa.components.tanyachatbot.message-list', [
            'messages' => $messages,
            'isSending' => $isSending,
        ])

        @include('livewire.siswa.components.tanyachatbot.chat-input', [
            'isSending' => $isSending,
        ])
    </div>
</div>