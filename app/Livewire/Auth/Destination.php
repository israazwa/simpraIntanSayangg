<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
#[Layout('layouts.guest')]
class Destination extends Component
{
    public function logout()
    {
        Auth::guard('web')->logout();

        Session::invalidate();
        Session::regenerateToken();

        return redirect()->route('login');
    }
    public function mount()
    {
        $user = Auth::user();

        // Jika role adalah siswa (atau mahasiswa), langsung lempar ke dashboard siswa
        if ($user && in_array($user->role, ['siswa', 'mahasiswa'])) {
            return redirect()->route('siswa.dashboard');
        }
    }

    public function goTo($destination)
    {
        return match ($destination) {
            'superadmin' => redirect()->route('superadmin.dashboard'),
            'admin' => redirect()->route('admin.dashboard'),
            'siswa' => redirect()->route('siswa.dashboard'),
            default => redirect()->route('dashboard'),
        };
    }

    public function render()
    {
        return view('livewire.auth.destination');
    }
}