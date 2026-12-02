<?php

namespace App\Livewire\Siswa\Components\Ai;

use Livewire\Attributes\Reactive;
use Livewire\Component;

class ChatHeader extends Component
{
    #[Reactive]
    public bool $hasHistory = false;

    public function resetConversation(): void
    {
        $this->dispatch('clear-ai-chat')->to('siswa.ai-bubble');
    }

    public function close(): void
    {
        $this->dispatch('close-ai-modal')->to('siswa.ai-bubble');
    }

    public function render()
    {
        return view('livewire.siswa.components.ai.chat-header');
    }
}