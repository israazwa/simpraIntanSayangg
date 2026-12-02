<?php

namespace App\Livewire\Siswa;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class Evaluasi extends Component
{
    public function render()
    {
        return view('livewire.siswa.evaluasi');
    }
}