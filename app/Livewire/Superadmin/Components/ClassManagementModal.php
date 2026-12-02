<?php

namespace App\Livewire\Superadmin\Components;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Classes;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\KelasDihapusSuperadminMail;

class ClassManagementModal extends Component
{
    public bool $isOpen = false;
    public ?int $dosenId = null;
    public string $dosenName = '';

    // State Edit Kelas
    public ?int $editingClassId = null;
    public string $edit_name = '';

    // State Hapus Kelas & Kode Verifikasi
    public ?int $deletingClassId = null;
    public ?string $deletingClassName = null;
    public string $verificationCode = '';
    public string $userVerificationInput = '';

    #[On('open-class-management-modal')]
    public function openModal(int $dosenId): void
    {
        $dosen = User::findOrFail($dosenId);
        $this->dosenId = $dosen->id;
        $this->dosenName = $dosen->name;
        $this->resetClassStates();
        $this->isOpen = true;
    }

    private function resetClassStates(): void
    {
        $this->editingClassId = null;
        $this->edit_name = '';
        $this->deletingClassId = null;
        $this->deletingClassName = null;
        $this->verificationCode = '';
        $this->userVerificationInput = '';
        $this->resetValidation();
    }

    public function startEditClass(int $classId, string $currentName): void
    {
        $this->resetClassStates();
        $this->editingClassId = $classId;
        $this->edit_name = $currentName;
    }

    public function cancelEditClass(): void
    {
        $this->editingClassId = null;
        $this->edit_name = '';
    }

    public function updateClass(): void
    {
        Gate::authorize('access-superadmin');

        $this->validate([
            'edit_name' => 'required|string|max:255',
        ]);

        $class = Classes::findOrFail($this->editingClassId);
        $newName = trim($this->edit_name);
        $this->cancelEditClass();

        $this->dispatch(
            'request-edit-confirmation',
            entityType: 'kelas',
            entityId: $class->id,
            entityTitle: "Ubah Nama Kelas: \"{$class->name}\" → \"{$newName}\"",
            payload: [
                'university_id' => $class->university_id,
                'name' => $newName,
            ]
        );
    }

    public function confirmDeleteClass(int $classId, string $className): void
    {
        $this->resetClassStates();
        $this->deletingClassId = $classId;
        $this->deletingClassName = $className;
        $this->generateNewVerificationCode();
    }

    public function cancelDeleteClass(): void
    {
        $this->deletingClassId = null;
        $this->deletingClassName = null;
        $this->verificationCode = '';
        $this->userVerificationInput = '';
        $this->resetValidation();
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
        Gate::authorize('access-superadmin');

        if (strtoupper(trim($this->userVerificationInput)) !== $this->verificationCode) {
            $this->addError('userVerificationInput', 'Kode verifikasi tidak cocok!');
            return;
        }

        if (!$this->deletingClassId) {
            return;
        }

        $class = Classes::with(['dosen'])->find($this->deletingClassId);

        if ($class) {
            // Cari user dosen pengampu
            $dosen = $class->dosen ?? User::find($class->dosen_id ?? $class->user_id);
            $className = $class->name;
            $classCode = $class->class_code;

            \Illuminate\Support\Facades\Log::info("Proses Hapus Kelas ID: {$class->id}", [
                'class_name' => $className,
                'dosen_found' => $dosen ? true : false,
                'dosen_email' => $dosen ? $dosen->email : 'N/A'
            ]);

            $class->delete();

            $emailStatusMessage = '';
            if ($dosen && !empty($dosen->email)) {
                try {
                    Mail::to($dosen->email)->send(
                        new KelasDihapusSuperadminMail($dosen->name, $className, $classCode)
                    );
                    $emailStatusMessage = " & notifikasi email terkirim ke ({$dosen->email})!";
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error("Error SMTP Hapus Kelas: " . $e->getMessage());
                    $emailStatusMessage = ", tetapi email gagal (Detail error ada di log server: " . $e->getMessage() . ")";
                }
            } else {
                $emailStatusMessage = ", tetapi email tidak terkirim karena Dosen/Admin pengampu kelas tidak ditemukan atau tidak memiliki email di database.";
            }

            $this->dispatch('toast-notification', [
                'type' => 'success',
                'message' => 'Kelas ' . $className . ' berhasil dihapus' . $emailStatusMessage
            ]);
        }

        $this->cancelDeleteClass();
        $this->dispatch('refresh-admin-data');
    }

    public function render()
    {
        $classes = $this->dosenId
            ? Classes::where('dosen_id', $this->dosenId)
                ->orWhere('user_id', $this->dosenId)
                ->orderBy('created_at', 'desc')
                ->get()
            : collect();

        return view('livewire.superadmin.components.class-management-modal', [
            'classes' => $classes,
        ]);
    }
}