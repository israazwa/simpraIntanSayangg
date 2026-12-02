<?php

namespace App\Livewire\Superadmin\Components;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\User;
use App\Models\University; // Pastikan model University ada
use App\Services\DashboardStatsService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;

class CreateUserModal extends Component
{
    public bool $isOpen = false;
    public bool $isAddingUniversity = false;

    // Field Form User
    public string $name = '';
    public string $email = '';
    public string $role = 'mahasiswa';
    public string $password = '';
    public ?int $university_id = null;

    // Field Form Universitas Baru
    public string $new_university_name = '';

    #[On('open-create-user-modal')]
    public function openModal(): void
    {
        $this->reset(['name', 'email', 'role', 'password', 'university_id', 'new_university_name', 'isAddingUniversity']);
        $this->resetValidation();
        $this->isOpen = true;
    }

    public function toggleAddUniversity(): void
    {
        $this->isAddingUniversity = !$this->isAddingUniversity;
        $this->new_university_name = '';
    }

    public function saveUniversity(): void
    {
        Gate::authorize('access-superadmin');

        $this->validate([
            'new_university_name' => 'required|string|max:255|unique:universities,name',
        ]);

        $university = University::create([
            'name' => $this->new_university_name,
        ]);

        $this->university_id = $university->id;
        $this->isAddingUniversity = false;
        $this->new_university_name = '';

        $this->dispatch('toast-notification', ['type' => 'success', 'message' => 'Perguruan Tinggi baru berhasil ditambahkan!']);
    }

    public function save(DashboardStatsService $statsService): void
    {
        Gate::authorize('access-superadmin');

        $validated = $this->validate([
            'university_id' => 'required|exists:universities,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:mahasiswa,dosen,admin,superadmin',
            'password' => 'required|string|min:8',
        ]);

        User::create([
            'university_id' => $validated['university_id'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        $statsService->clearCache();
        $this->isOpen = false;

        $this->dispatch('toast-notification', ['type' => 'success', 'message' => 'User baru berhasil dibuat.']);
        $this->dispatch('refresh-dashboard');
    }

    public function render()
    {
        return view('livewire.superadmin.components.create-user-modal', [
            'universities' => University::orderBy('name', 'asc')->get()
        ]);
    }
}