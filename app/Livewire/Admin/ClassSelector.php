<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use App\Models\Classes;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.admin')]
class ClassSelector extends Component
{
    // State Modal Edit Kelas (Nama & Deskripsi)
    public bool $isEditOpen = false;
    public ?int $editingClassId = null;
    public string $edit_name = '';
    public string $edit_description = '';

    // State Modal Delete Kelas & Kode Verifikasi 12s
    public bool $isDeleteOpen = false;
    public ?int $deletingClassId = null;
    public string $deletingClassName = '';
    public string $verificationCode = '';
    public string $userVerificationInput = '';

    #[On('refresh-class-selector')]
    public function refresh(): void
    {
    }

    // --- PILIH KELAS & MASUK DASHBOARD ---
    public function selectClass(int $classId): void
    {
        $class = Classes::where('id', $classId)
            ->where(function ($q) {
                $q->where('dosen_id', Auth::id())
                    ->orWhere('user_id', Auth::id());
            })->firstOrFail();

        session(['active_class_id' => $class->id]);

        $this->redirect(route('admin.dashboard'), navigate: true);
    }

    // --- EDIT KELAS (NAMA & DESKRIPSI) ---
    public function openEditModal(int $classId): void
    {
        $class = Classes::where('id', $classId)
            ->where(function ($q) {
                $q->where('dosen_id', Auth::id())
                    ->orWhere('user_id', Auth::id());
            })->firstOrFail();

        $this->editingClassId = $class->id;
        $this->edit_name = $class->name;
        $this->edit_description = $class->description ?? '';
        $this->resetValidation();
        $this->isEditOpen = true;
    }

    public function updateClass(): void
    {
        $validated = $this->validate([
            'edit_name' => 'required|string|max:255',
            'edit_description' => 'nullable|string',
        ]);

        $class = Classes::where('id', $this->editingClassId)
            ->where(function ($q) {
                $q->where('dosen_id', Auth::id())
                    ->orWhere('user_id', Auth::id());
            })->firstOrFail();

        $class->update([
            'name' => $validated['edit_name'],
            'description' => $validated['edit_description'],
        ]);

        $this->isEditOpen = false;
        $this->dispatch('toast-notification', ['type' => 'success', 'message' => 'Data kelas berhasil diperbarui!']);
    }

    // --- HAPUS KELAS DENGAN KODE REFRESH 12s ---
    public function openDeleteModal(int $classId): void
    {
        $class = Classes::where('id', $classId)
            ->where(function ($q) {
                $q->where('dosen_id', Auth::id())
                    ->orWhere('user_id', Auth::id());
            })->firstOrFail();

        $this->deletingClassId = $class->id;
        $this->deletingClassName = $class->name;
        $this->generateNewVerificationCode();

        $this->isDeleteOpen = true;
    }

    public function generateNewVerificationCode(): void
    {
        if ($this->deletingClassId) {
            $this->verificationCode = strtoupper(Str::random(4));
            $this->userVerificationInput = '';
            $this->resetValidation('userVerificationInput');
        }
    }

    public function deleteClass(): void
    {
        if (strtoupper(trim($this->userVerificationInput)) !== $this->verificationCode) {
            $this->addError('userVerificationInput', 'Kode verifikasi tidak cocok atau telah kedaluwarsa!');
            return;
        }

        $class = Classes::where('id', $this->deletingClassId)
            ->where(function ($q) {
                $q->where('dosen_id', Auth::id())
                    ->orWhere('user_id', Auth::id());
            })->firstOrFail();

        $class->delete();

        if (session('active_class_id') == $this->deletingClassId) {
            session()->forget('active_class_id');
        }

        $this->isDeleteOpen = false;
        $this->dispatch('toast-notification', ['type' => 'success', 'message' => 'Kelas berhasil dihapus!']);
    }

    public function render()
    {
        $myClasses = Classes::query()
            ->where(function ($q) {
                $q->where('dosen_id', Auth::id())
                    ->orWhere('user_id', Auth::id());
            })
            ->withCount('students as students_count')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livewire.admin.class-selector', [
            'classes' => $myClasses
        ]);
    }
}