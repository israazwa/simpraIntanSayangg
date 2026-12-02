<?php

namespace App\Livewire\Superadmin\Components\ChatLogs;

use App\Models\AiChatSession;
use Livewire\Attributes\On;
use Livewire\Component;

class ChatDetailModal extends Component
{
    public bool $isOpen = false;
    public ?int $sessionId = null;

    #[On('open-chat-detail-modal')]
    public function open(int $sessionId): void
    {
        $this->sessionId = $sessionId;
        $this->isOpen = true;
    }

    public function close(): void
    {
        $this->isOpen = false;
        $this->sessionId = null;
    }

    public function render()
    {
        $session = $this->isOpen && $this->sessionId
            ? AiChatSession::with(['user:id,name,nim,email', 'messages'])->find($this->sessionId)
            : null;

        return view('livewire.superadmin.components.chat-logs.chat-detail-modal', [
            'session' => $session,
        ]);
    }
}