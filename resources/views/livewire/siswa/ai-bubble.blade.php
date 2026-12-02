<div style="position: fixed; bottom: 28px; right: 32px; z-index: 9999;"
     class="font-sans flex flex-col items-end"
     x-data="{ open: @entangle('isOpen') }"
     x-init="$watch('open', value => { if (value) { $nextTick(() => $dispatch('ai-modal-opened')); } })"
     @click.outside="if (open) $wire.closeModal()"
     @keydown.escape.window="if (open) $wire.closeModal()">

    <div x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-3 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-3 scale-95"
         x-cloak
         style="width: min(360px, calc(100vw - 32px)); max-width: 360px; height: min(460px, calc(100vh - 120px)); max-height: 460px; margin-bottom: 14px; border-color: #D9E2F2;"
         class="bg-white rounded-3xl shadow-2xl border flex flex-col overflow-hidden">

        <livewire:siswa.components.ai.chat-header 
            :has-history="$isResumedSession"
            wire:key="ai-chat-header-stable" />

        <div style="flex: 1 1 0%; min-height: 0; width: 100%; overflow: hidden;" class="flex flex-col">
            <livewire:siswa.components.ai.message-list 
                :messages="$messages" 
                :is-typing="$isTyping"
                :is-resumed="$isResumedSession"
                wire:key="ai-message-list-stable" />
        </div>

        <livewire:siswa.components.ai.chat-input 
            :disabled="$isTyping"
            wire:key="ai-chat-input-stable" />
    </div>

    <button type="button"
            wire:click="toggleModal"
            wire:loading.attr="disabled"
            wire:target="toggleModal"
            :aria-label="open ? 'Tutup SIMPRA Assistant' : 'Buka SIMPRA Assistant'"
            :title="open ? 'Tutup SIMPRA Assistant' : 'Tanya SIMPRA Assistant'"
            style="width: 54px; height: 54px; background: linear-gradient(135deg, #3B5BDB 0%, #8B5CF6 100%); box-shadow: 0 10px 25px -4px rgba(59, 91, 219, 0.45);"
            class="group relative flex items-center justify-center text-white rounded-full hover:scale-105 active:scale-95 transition-all duration-300 ease-out cursor-pointer shrink-0">
        
        <span style="position: absolute; top: 2px; right: 2px;" class="flex h-3 w-3 z-10">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500 border-2 border-white"></span>
        </span>

        <div class="relative w-6 h-6 flex items-center justify-center">
            <svg :class="open ? 'opacity-0 rotate-90 scale-50 pointer-events-none' : 'opacity-100 rotate-0 scale-100'"
                 style="transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.2s ease;"
                 class="w-6 h-6 text-white absolute inset-0"
                 viewBox="0 0 24 24"
                 fill="currentColor">
                <path d="M12 2C12.35 7.35 16.65 11.65 22 12C16.65 12.35 12.35 16.65 12 22C11.65 16.65 7.35 12.35 2 12C7.35 11.65 11.65 7.35 12 2Z" />
                <path d="M19 3C19.15 4.85 20.15 5.85 22 6C20.15 6.15 19.15 7.15 19 9C18.85 7.15 17.85 6.15 16 6C17.85 5.85 18.85 4.85 19 3Z" opacity="0.85" />
            </svg>

            <svg :class="open ? 'opacity-100 rotate-0 scale-100' : 'opacity-0 -rotate-90 scale-50 pointer-events-none'"
                 style="transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.2s ease;"
                 class="w-6 h-6 text-white absolute inset-0"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2.4"
                 stroke-linecap="round"
                 stroke-linejoin="round">
                <path d="M18 6 6 18" />
                <path d="m6 6 12 12" />
            </svg>
        </div>
    </button>
</div>