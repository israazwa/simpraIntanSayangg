<?php

namespace App\Livewire\Siswa\Components\Ai;

use Livewire\Attributes\Reactive;
use Livewire\Component;

class ChatInput extends Component
{
    public string $messageText = '';

    #[Reactive]
    public bool $disabled = false;

    public array $quickPrompts = [
        'Orientasi tangan pelepasan plasenta',
        'Tanda bahaya retensio plasenta',
        'Berikan 1 soal kasus & rasionalnya',
    ];

    public function send(): void
    {
        $text = trim($this->messageText);
        if ($text === '' || $this->disabled) {
            return;
        }

        $this->reset('messageText');
        $this->dispatch('send-ai-message', prompt: $text, isQuickPrompt: false)->to('siswa.ai-bubble');
    }

    public function selectQuickPrompt(string $prompt): void
    {
        if ($this->disabled) {
            return;
        }

        $this->dispatch('send-ai-message', prompt: $prompt, isQuickPrompt: true)->to('siswa.ai-bubble');
    }

    public function render()
    {
        return view('livewire.siswa.components.ai.chat-input');
    }
}