<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;

#[Layout('layouts.admin')]
class MateriPembelajaran extends Component
{
    #[On('refresh-materi-page')]
    public function refresh(): void
    {
    }

    public function render()
    {
        $activeClassId = session('active_class_id');

        return view('livewire.admin.materi-pembelajaran', [
            'activeClassId' => $activeClassId,
        ]);
    }
}