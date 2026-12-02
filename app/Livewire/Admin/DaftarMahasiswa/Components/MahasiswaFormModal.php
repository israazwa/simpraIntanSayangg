<?php

namespace App\Livewire\Admin\DaftarMahasiswa\Components;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\User;
use App\Models\Classes;
use Illuminate\Support\Facades\Hash;

class MahasiswaFormModal extends Component
{
    public bool $isOpen = false;
    public ?int $mahasiswaId = null;
    public string $name = '';
    public string $email = '';
    public ?string $nim = '';

    #[On('openMahasiswaModal')]
    public function openModal(?int $id = null): void
    {
        $this->resetValidation();
        $this->reset(['name', 'email', 'nim', 'mahasiswaId']);

        if ($id) {
            $mahasiswa = User::findOrFail($id);
            $this->mahasiswaId = $mahasiswa->id;
            $this->name = $mahasiswa->name;
            $this->email = $mahasiswa->email;
            $this->nim = $mahasiswa->nim;
        }

        $this->isOpen = true;
    }

    public function closeModal(): void
    {
        $this->isOpen = false;
        $this->resetValidation();
        $this->reset(['name', 'email', 'nim', 'mahasiswaId']);
    }

    public function save(): void
    {
        $activeClassId = session('active_class_id');

        if (!$activeClassId) {
            $this->dispatch('toast-notification', ['type' => 'danger', 'message' => 'Pilih kelas aktif terlebih dahulu!']);
            return;
        }

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $this->mahasiswaId,
            'nim' => 'nullable|string|max:50',
        ];

        $this->validate($rules, [
            'name.required' => 'Nama mahasiswa wajib diisi!',
            'email.required' => 'Email wajib diisi!',
            'email.unique' => 'Email sudah terdaftar!',
        ]);

        // 1. Simpan/Update data User Mahasiswa
        $mahasiswa = User::updateOrCreate(
            ['id' => $this->mahasiswaId],
            [
                'name' => $this->name,
                'email' => $this->email,
                'nim' => $this->nim,
                'role' => 'mahasiswa',
                'password' => $this->mahasiswaId ? User::find($this->mahasiswaId)->password : Hash::make('password123'),
            ]
        );

        // 2. Hubungkan otomatis ke kelas aktif saat ini di tabel pivot `class_user`
        $mahasiswa->enrolledClasses()->syncWithoutDetaching([
            $activeClassId => [
                'joined_at' => now(),
                'is_active' => true,
            ]
        ]);

        $this->closeModal();
        $this->dispatch('refreshMahasiswaTable');
        $this->dispatch('toast-notification', ['type' => 'success', 'message' => 'Mahasiswa berhasil ditambahkan ke kelas ini!']);
    }

    public function render()
    {
        $activeClass = Classes::find(session('active_class_id'));

        return view('livewire.admin.daftar-mahasiswa.components.mahasiswa-form-modal', [
            'activeClass' => $activeClass
        ]);
    }
}