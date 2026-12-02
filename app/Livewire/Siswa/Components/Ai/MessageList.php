<?php

namespace App\Livewire\Siswa\Components\Ai;

use Livewire\Attributes\Reactive;
use Livewire\Component;

class MessageList extends Component
{
    #[Reactive]
    public array $messages = [];

    #[Reactive]
    public bool $isTyping = false;

    #[Reactive]
    public bool $isResumed = false;

    public function render()
    {
        return view('livewire.siswa.components.ai.message-list');
    }
}