<?php

namespace App\Livewire\Superadmin;

use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.superadmin')]
class Vrsetting extends Component
{
    public function mount(): void
    {
        Gate::authorize('access-superadmin');
    }

    public function render()
    {
        return view('livewire.superadmin.vrsetting');
    }
}