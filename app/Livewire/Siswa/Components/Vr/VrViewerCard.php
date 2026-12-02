<?php

namespace App\Livewire\Siswa\Components\Vr;

use Livewire\Component;
use Livewire\Attributes\Reactive;

class VrViewerCard extends Component
{
    public string $vrUrl;

    #[Reactive]
    public array $step = [];

    #[Reactive]
    public bool $isStarted = false;

    public function launchVr(): void
    {
        $this->dispatch('start-vr-session')->to('siswa.vr');
        $this->dispatch('vr-launched');
    }

    public function render()
    {
        return view('livewire.siswa.components.vr.vr-viewer-card');
    }
}