<?php

namespace App\Livewire\Superadmin;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Gate;

#[Layout('layouts.superadmin')]
class KelolaAdmin extends Component
{
    public function mount(): void
    {
        Gate::authorize('access-superadmin');
    }

    #[On('refresh-admin-data')]
    public function refreshData(): void
    {
        // Re-render otomatis saat ada penambahan Univ, Dosen, atau Kelas
    }

    public function render()
    {
        return view('livewire.superadmin.kelola-admin');
    }
}