<?php

namespace App\Livewire\Admin\DaftarMahasiswa\Components;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\User;
use App\Models\Classes;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\MahasiswaKeluarkanklasMail;
use App\Mail\AdminKeluarkanklasMail;
use Illuminate\Support\Facades\Auth;

class DeleteConfirmModal extends Component
{
    public bool $isOpen = false;
    public ?int $mahasiswaId = null;
    public string $mahasiswaName = '';
    public string $challengeCode = '';
    public string $userInputCode = '';

    #[On('openDeleteConfirmModal')]
    public function openModal(int $id): void
    {
        $this->resetValidation();
        $this->mahasiswaId = $id;
        $mahasiswa = User::find($id);
        $this->mahasiswaName = $mahasiswa?->name ?? 'Mahasiswa';

        $this->generateChallengeCode();
        $this->isOpen = true;
    }

    public function generateChallengeCode(): void
    {
        // Acak kode 5 karakter baru & reset inputan admin
        $this->challengeCode = strtoupper(Str::random(5));
        $this->userInputCode = '';
        $this->resetValidation('userInputCode');
    }

    public function closeModal(): void
    {
        $this->isOpen = false;
        $this->resetValidation();
        $this->reset(['userInputCode', 'mahasiswaId', 'mahasiswaName', 'challengeCode']);
    }

    public function processDelete(): void
    {
        if (strtoupper(trim($this->userInputCode)) !== $this->challengeCode) {
            $this->addError('userInputCode', 'Kode verifikasi tidak sesuai atau sudah kedaluwarsa!');
            return;
        }

        $activeClassId = session('active_class_id');
        $activeClass = Classes::find($activeClassId);
        $student = User::findOrFail($this->mahasiswaId);
        $currentAdmin = auth::user();

        if ($activeClass) {
            // 1. Lepaskan mahasiswa dari kelas aktif
            $student->enrolledClasses()->detach($activeClassId);

            // 2. Kirim Email ke Mahasiswa (Pemberitahuan Ditendang)
            if ($student->email) {
                try {
                    Mail::to($student->email)->send(
                        new MahasiswaKeluarkanklasMail($student->name, $activeClass->name, $activeClass->class_code)
                    );
                } catch (\Exception $e) {
                    // Mencegah kegagalan pengiriman email menghentikan transaksi
                }
            }

            // 3. Kirim Email Konfirmasi ke Admin (Penanggung Jawab Aksi)
            if ($currentAdmin && $currentAdmin->email) {
                try {
                    Mail::to($currentAdmin->email)->send(
                        new AdminKeluarkanklasMail($currentAdmin->name, $student->name, $student->nim, $activeClass->name)
                    );
                } catch (\Exception $e) {
                    // Mencegah error
                }
            }

            $this->dispatch('toast-notification', [
                'type' => 'success',
                'message' => 'Mahasiswa berhasil dikeluarkan dari kelas dan email pemberitahuan telah dikirim!'
            ]);
        }

        $this->closeModal();
        $this->dispatch('refreshMahasiswaTable');
    }

    public function render()
    {
        return view('livewire.admin.daftar-mahasiswa.components.delete-confirm-modal');
    }
}