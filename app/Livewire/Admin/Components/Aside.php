<?php

namespace App\Livewire\Admin\Components;

use Livewire\Component;
use App\Models\Classes;
use Illuminate\Support\Facades\Auth;

class Aside extends Component
{
    public function render()
    {
        $activeClassId = session('active_class_id');
        $activeClass = $activeClassId ? Classes::find($activeClassId) : null;

        return view('livewire.admin.components.aside', [
            'activeClass' => $activeClass,
        ]);
    }
}