<?php

namespace App\Livewire\Admin\DaftarMahasiswa\Components;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use App\Models\Classes;
use App\Models\Material;
use App\Models\Quiz;

class MahasiswaTable extends Component
{
    use WithPagination;

    public string $search = '';
    public int $perPage = 10;

    protected $listeners = ['refreshMahasiswaTable' => '$refresh'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    // METHOD EDIT MAHASISWA (DISPATCH KE MODAL FORM)
    public function editMahasiswa(int $id): void
    {
        $this->dispatch('openMahasiswaModal', id: $id);
    }

    // METHOD HAPUS / KELUARKAN (DISPATCH KE MODAL KONFIRMASI)
    public function confirmDelete(int $id): void
    {
        $this->dispatch('openDeleteConfirmModal', id: $id);
    }

    public function render()
    {
        $activeClassId = session('active_class_id');

        if (!$activeClassId) {
            return view('livewire.admin.daftar-mahasiswa.components.mahasiswa-table', [
                'mahasiswa' => collect(),
                'activeClass' => null,
                'totalItems' => 0
            ]);
        }

        $activeClass = Classes::find($activeClassId);

        // Hitung total item pembelajaran (Material + Quiz)
        $totalMaterials = Material::where('class_id', $activeClassId)->count();
        $totalQuizzes = Quiz::where('class_id', $activeClassId)->where('is_active', true)->count();
        $totalItems = $totalMaterials + $totalQuizzes;

        // Ambil mahasiswa terdaftar di kelas aktif beserta progress belajarnya
        $mahasiswa = User::where('role', 'mahasiswa')
            ->whereHas('enrolledClasses', function ($q) use ($activeClassId) {
                $q->where('classes.id', $activeClassId);
            })
            ->with([
                'materialProgresses' => function ($q) {
                    $q->where('is_completed', true);
                }
            ])
            ->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%')
                    ->orWhere('nim', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate($this->perPage);

        return view('livewire.admin.daftar-mahasiswa.components.mahasiswa-table', [
            'mahasiswa' => $mahasiswa,
            'activeClass' => $activeClass,
            'totalItems' => $totalItems
        ]);
    }
}