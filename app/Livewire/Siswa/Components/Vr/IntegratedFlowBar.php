<?php

namespace App\Livewire\Siswa\Components\Vr;

use Livewire\Component;
use Livewire\Attributes\Reactive;

class IntegratedFlowBar extends Component
{
    #[Reactive]
    public array $flows = [];

    public function render()
    {
        return view('livewire.siswa.components.vr.integrated-flow-bar');
    }
}