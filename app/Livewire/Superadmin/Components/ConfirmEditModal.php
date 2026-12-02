<?php

namespace App\Livewire\Superadmin\Components;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\University;
use App\Models\User;
use App\Models\Classes;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;

class ConfirmEditModal extends Component
{
    public bool $isOpen = false;
    public string $entityType = ''; // 'university' | 'dosen' | 'kelas'
    public ?int $entityId = null;
    public string $entityTitle = '';
    public array $payload = [];

    public string $verificationCode = '';
    public string $userVerificationInput = '';

    #[On('request-edit-confirmation')]
    public function openConfirmation(string $entityType, int $entityId, string $entityTitle, array $payload): void
    {
        $this->entityType = $entityType;
        $this->entityId = $entityId;
        $this->entityTitle = $entityTitle;
        $this->payload = $payload;
        $this->generateNewCode();
        $this->isOpen = true;
    }

    public function generateNewCode(): void
    {
        if ($this->isOpen || $this->entityId) {
            $this->verificationCode = strtoupper(Str::random(4));
            $this->userVerificationInput = '';
            $this->resetValidation('userVerificationInput');
        }
    }

    public function closeModal(): void
    {
        $this->isOpen = false;
        $this->entityType = '';
        $this->entityId = null;
        $this->entityTitle = '';
        $this->payload = [];
        $this->verificationCode = '';
        $this->userVerificationInput = '';
        $this->resetValidation();
    }

    public function confirmAndApply(): void
    {
        Gate::authorize('access-superadmin');

        if (strtoupper(trim($this->userVerificationInput)) !== $this->verificationCode) {
            $this->addError('userVerificationInput', 'Kode verifikasi tidak cocok! Silakan cek kembali.');
            return;
        }

        if ($this->entityType === 'university') {
            $univ = University::findOrFail($this->entityId);
            $univ->update([
                'name' => trim($this->payload['name']),
            ]);
            $message = "Nama Perguruan Tinggi berhasil diperbarui menjadi {$univ->name}!";
        } elseif ($this->entityType === 'dosen') {
            $dosen = User::findOrFail($this->entityId);
            $updateData = [
                'university_id' => $this->payload['university_id'],
                'name' => trim($this->payload['name']),
                'email' => trim($this->payload['email']),
                'nidn' => trim($this->payload['nidn'] ?? '') ?: null,
            ];
            if (!empty($this->payload['password'])) {
                $updateData['password'] = Hash::make($this->payload['password']);
            }
            $dosen->update($updateData);
            $message = "Data Dosen {$dosen->name} berhasil diperbarui!";
        } elseif ($this->entityType === 'kelas') {
            $kelas = Classes::findOrFail($this->entityId);
            $kelas->update([
                'university_id' => $this->payload['university_id'] ?? $kelas->university_id,
                'name' => trim($this->payload['name']),
            ]);
            $message = "Data Kelas {$kelas->name} berhasil diperbarui!";
        } else {
            $this->closeModal();
            return;
        }

        $this->closeModal();
        $this->dispatch('edit-confirmed-success');
        $this->dispatch('toast-notification', [
            'type' => 'success',
            'message' => $message,
        ]);
        $this->dispatch('refresh-admin-data');
    }

    public function render()
    {
        return view('livewire.superadmin.components.confirm-edit-modal');
    }
}