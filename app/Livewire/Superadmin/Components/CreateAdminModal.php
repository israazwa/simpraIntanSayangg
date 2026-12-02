<?php

namespace App\Livewire\Superadmin\Components;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\User;
use App\Models\University;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;

class CreateAdminModal extends Component
{
    public string $dosenMode = 'existing'; // 'existing' | 'new'
    public ?int $university_id = null;
    public ?int $selected_dosen_id = null;

    // Form Buat Dosen Baru
    public string $name = '';
    public string $email = '';
    public string $nidn = '';
    public string $password = '';

    // State Edit Dosen Terdaftar
    public bool $isEditingDosen = false;
    public string $edit_dosen_name = '';
    public string $edit_dosen_email = '';
    public string $edit_dosen_nidn = '';
    public string $edit_dosen_password = '';

    #[On('university-selected')]
    public function syncUniversity(int $universityId): void
    {
        $this->university_id = $universityId;
        $this->selected_dosen_id = null;
        $this->isEditingDosen = false;

        $hasDosen = User::whereIn('role', ['dosen', 'admin'])
            ->where('university_id', $universityId)
            ->exists();

        $this->dosenMode = $hasDosen ? 'existing' : 'new';
        $this->resetValidation();
    }

    public function updatedUniversityId(): void
    {
        $this->selected_dosen_id = null;
        $this->isEditingDosen = false;
        $this->resetValidation();
    }

    public function updatedSelectedDosenId(): void
    {
        $this->isEditingDosen = false;
        $this->resetValidation();
    }

    public function updatedDosenMode(): void
    {
        $this->isEditingDosen = false;
        $this->resetValidation();
    }

    public function startEditDosen(): void
    {
        $this->validate([
            'selected_dosen_id' => 'required|exists:users,id',
        ], [
            'selected_dosen_id.required' => 'Pilih Dosen yang ingin diedit.',
        ]);

        $dosen = User::findOrFail($this->selected_dosen_id);
        $this->edit_dosen_name = $dosen->name;
        $this->edit_dosen_email = $dosen->email;
        $this->edit_dosen_nidn = $dosen->nidn ?? '';
        $this->edit_dosen_password = '';
        $this->isEditingDosen = true;
        $this->resetValidation();
    }

    public function cancelEditDosen(): void
    {
        $this->isEditingDosen = false;
        $this->reset(['edit_dosen_name', 'edit_dosen_email', 'edit_dosen_nidn', 'edit_dosen_password']);
        $this->resetValidation();
    }

    public function requestSaveDosenEdit(): void
    {
        Gate::authorize('access-superadmin');

        $validated = $this->validate([
            'university_id' => 'required|exists:universities,id',
            'selected_dosen_id' => 'required|exists:users,id',
            'edit_dosen_name' => 'required|string|max:255',
            'edit_dosen_email' => 'required|email|unique:users,email,' . $this->selected_dosen_id,
            'edit_dosen_nidn' => 'nullable|string|max:50',
            'edit_dosen_password' => 'nullable|string|min:8',
        ], [
            'edit_dosen_name.required' => 'Nama lengkap dosen wajib diisi.',
            'edit_dosen_email.required' => 'Email dosen wajib diisi.',
            'edit_dosen_email.unique' => 'Email ini sudah digunakan akun lain.',
            'edit_dosen_password.min' => 'Password baru minimal 8 karakter.',
        ]);

        $dosen = User::findOrFail($validated['selected_dosen_id']);

        $this->dispatch(
            'request-edit-confirmation',
            entityType: 'dosen',
            entityId: $dosen->id,
            entityTitle: "Ubah Data Dosen: {$dosen->name} ({$validated['edit_dosen_email']})",
            payload: [
                'university_id' => $validated['university_id'],
                'name' => $validated['edit_dosen_name'],
                'email' => $validated['edit_dosen_email'],
                'nidn' => $validated['edit_dosen_nidn'],
                'password' => $validated['edit_dosen_password'],
            ]
        );
    }

    #[On('edit-confirmed-success')]
    public function handleEditSuccess(): void
    {
        $this->isEditingDosen = false;
        $this->reset(['edit_dosen_name', 'edit_dosen_email', 'edit_dosen_nidn', 'edit_dosen_password']);
    }

    public function proceed(): void
    {
        Gate::authorize('access-superadmin');

        if ($this->dosenMode === 'existing') {
            $validated = $this->validate([
                'university_id' => 'required|exists:universities,id',
                'selected_dosen_id' => 'required|exists:users,id',
            ], [
                'university_id.required' => 'Perguruan Tinggi wajib dipilih.',
                'selected_dosen_id.required' => 'Silakan pilih Dosen Pengampu atau klik "+ Buat Dosen Baru".',
            ]);

            $this->dispatch('dosen-selected', universityId: (int) $validated['university_id'], dosenId: (int) $validated['selected_dosen_id']);
            $this->dispatch('wizard-go-step', step: 3);
            return;
        }

        $validated = $this->validate([
            'university_id' => 'required|exists:universities,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'nidn' => 'nullable|string|max:50',
            'password' => 'required|string|min:8',
        ], [
            'university_id.required' => 'Perguruan Tinggi wajib dipilih.',
            'name.required' => 'Nama lengkap dosen wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'password.required' => 'Password minimal 8 karakter wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $dosen = User::create([
            'university_id' => $validated['university_id'],
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'nidn' => trim($validated['nidn']) ?: null,
            'role' => 'admin',
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        $univId = (int) $validated['university_id'];
        $this->selected_dosen_id = $dosen->id;
        $this->dosenMode = 'existing';
        $this->reset(['name', 'email', 'nidn', 'password']);
        $this->resetValidation();

        $this->dispatch('toast-notification', ['type' => 'success', 'message' => 'Akun Admin/Dosen berhasil dibuat!']);
        $this->dispatch('dosen-selected', universityId: $univId, dosenId: $dosen->id);
        $this->dispatch('wizard-go-step', step: 3);
        $this->dispatch('refresh-admin-data');
    }

    public function render()
    {
        $dosens = $this->university_id
            ? User::whereIn('role', ['dosen', 'admin'])
                ->where('university_id', $this->university_id)
                ->orderBy('name', 'asc')
                ->get()
            : collect();

        return view('livewire.superadmin.components.create-admin-modal', [
            'universities' => University::orderBy('name', 'asc')->get(),
            'dosens' => $dosens,
        ]);
    }
}