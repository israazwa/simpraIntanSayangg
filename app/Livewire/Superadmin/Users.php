<?php

namespace App\Livewire\Superadmin;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.superadmin')]
class Users extends Component
{
    public function render()
    {
        return view('livewire.superadmin.users');
    }
}