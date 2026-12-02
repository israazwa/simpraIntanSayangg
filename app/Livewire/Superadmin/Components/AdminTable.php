<?php

namespace App\Livewire\Superadmin\Components;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;
use App\Models\User;
use App\Models\University;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Mail\AdminAkunDihapusMail;
use App\Mail\SuperadminKonfirmasiHapusAdminMail;

class AdminTable extends Component
{
    use WithPagination;

    public string $search = '';
    public ?int $selectedUniversityId = null;

    // State untuk Modal Edit Dosen/Admin
    public bool $isEditOpen = false;
    public ?int $editingUserId = null;
    public ?int $edit_university_id = null;
    public string $edit_name = '';
    public string $edit_email = '';
    public string $edit_nidn = '';
    public string $edit_password = '';

    // State untuk Modal Edit Perguruan Tinggi
    public bool $isEditUnivOpen = false;
    public ?int $editingUniversityId = null;
    public string $edit_univ_name = '';

    // State untuk Modal Hapus & Kode Verifikasi 12 Detik
    public bool $isDeleteOpen = false;
    public ?int $deletingUserId = null;
    public string $deletingUserName = '';
    public string $verificationCode = '';
    public string $userVerificationInput = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedSelectedUniversityId(): void
    {
        $this->resetPage();
    }

    #[On('refresh-admin-data')]
    public function refresh(): void
    {
    }

    // --- LOGIKA EDIT ADMIN / DOSEN (MENGARAH KE MODAL KONFIRMASI 15 DETIK) ---
    public function openEditModal(int $userId): void
    {
        $user = User::findOrFail($userId);

        $this->editingUserId = $user->id;
        $this->edit_university_id = $user->university_id;
        $this->edit_name = $user->name;
        $this->edit_email = $user->email;
        $this->edit_nidn = $user->nidn ?? '';
        $this->edit_password = '';

        $this->resetValidation();
        $this->isEditOpen = true;
    }

    public function updateAdmin(): void
    {
        Gate::authorize('access-superadmin');

        $validated = $this->validate([
            'edit_university_id' => 'required|exists:universities,id',
            'edit_name' => 'required|string|max:255',
            'edit_email' => 'required|email|unique:users,email,' . $this->editingUserId,
            'edit_nidn' => 'nullable|string|max:50',
            'edit_password' => 'nullable|string|min:8',
        ]);

        $user = User::findOrFail($this->editingUserId);
        $this->isEditOpen = false;

        $this->dispatch(
            'request-edit-confirmation',
            entityType: 'dosen',
            entityId: $user->id,
            entityTitle: "Ubah Data Dosen: {$user->name} ({$validated['edit_email']})",
            payload: [
                'university_id' => $validated['edit_university_id'],
                'name' => $validated['edit_name'],
                'email' => $validated['edit_email'],
                'nidn' => $validated['edit_nidn'],
                'password' => $validated['edit_password'],
            ]
        );
    }

    // --- LOGIKA EDIT PERGURUAN TINGGI (MENGARAH KE MODAL KONFIRMASI 15 DETIK) ---
    public function openEditUnivModal(int $universityId): void
    {
        $univ = University::findOrFail($universityId);

        $this->editingUniversityId = $univ->id;
        $this->edit_univ_name = $univ->name;

        $this->resetValidation();
        $this->isEditUnivOpen = true;
    }

    public function updateUniversity(): void
    {
        Gate::authorize('access-superadmin');

        $validated = $this->validate([
            'editingUniversityId' => 'required|exists:universities,id',
            'edit_univ_name' => 'required|string|max:255|unique:universities,name,' . $this->editingUniversityId,
        ], [
            'edit_univ_name.required' => 'Nama Perguruan Tinggi wajib diisi.',
            'edit_univ_name.unique' => 'Nama Perguruan Tinggi tersebut sudah terdaftar.',
        ]);

        $univ = University::findOrFail($validated['editingUniversityId']);
        $this->isEditUnivOpen = false;

        $this->dispatch(
            'request-edit-confirmation',
            entityType: 'university',
            entityId: $univ->id,
            entityTitle: "Ubah Perguruan Tinggi: \"{$univ->name}\" → \"{$validated['edit_univ_name']}\"",
            payload: [
                'name' => $validated['edit_univ_name'],
            ]
        );
    }

    // --- LOGIKA HAPUS ADMIN ---
    public function openDeleteModal(int $userId): void
    {
        $user = User::findOrFail($userId);

        $this->deletingUserId = $user->id;
        $this->deletingUserName = $user->name;
        $this->generateNewVerificationCode();

        $this->isDeleteOpen = true;
    }

    public function generateNewVerificationCode(): void
    {
        if ($this->deletingUserId) {
            $this->verificationCode = strtoupper(Str::random(4));
            $this->userVerificationInput = '';
            $this->resetValidation('userVerificationInput');
        }
    }

    public function deleteAdmin(): void
    {
        Gate::authorize('access-superadmin');

        if (strtoupper(trim($this->userVerificationInput)) !== $this->verificationCode) {
            $this->addError('userVerificationInput', 'Kode verifikasi tidak cocok atau telah kedaluwarsa!');
            return;
        }

        $user = User::findOrFail($this->deletingUserId);
        $deletedAdminName = $user->name;
        $deletedAdminEmail = $user->email;
        $superadmin = Auth::user();

        // 1. Hapus Akun Admin/Dosen dari Database
        $user->delete();

        // 2. Kirim Email Notifikasi ke Admin yang Dihapus
        if (!empty($deletedAdminEmail)) {
            try {
                Mail::to($deletedAdminEmail)->send(
                    new AdminAkunDihapusMail($deletedAdminName, $deletedAdminEmail)
                );
            } catch (\Exception $e) {
                Log::error("Gagal kirim email ke Admin yang dihapus: " . $e->getMessage());
            }
        }

        // 3. Kirim Email Konfirmasi ke Superadmin
        if ($superadmin && !empty($superadmin->email)) {
            try {
                Mail::to($superadmin->email)->send(
                    new SuperadminKonfirmasiHapusAdminMail($superadmin->name, $deletedAdminName, $deletedAdminEmail)
                );
            } catch (\Exception $e) {
                Log::error("Gagal kirim email konfirmasi ke Superadmin: " . $e->getMessage());
            }
        }

        $this->isDeleteOpen = false;
        $this->deletingUserId = null;
        $this->deletingUserName = '';
        $this->verificationCode = '';
        $this->userVerificationInput = '';

        $this->dispatch('toast-notification', [
            'type' => 'success',
            'message' => 'Akun ' . $deletedAdminName . ' berhasil dihapus & notifikasi email telah dikirimkan!'
        ]);
    }

    public function render()
    {
        $admins = User::query()
            ->whereIn('role', ['dosen', 'admin'])
            ->with(['university'])
            ->withCount('taughtClasses as classes_count')
            ->when($this->search, function ($q) {
                $q->where(function ($sub) {
                    $sub->where('name', 'like', "%{$this->search}%")
                        ->orWhere('email', 'like', "%{$this->search}%")
                        ->orWhere('nidn', 'like', "%{$this->search}%");
                });
            })
            ->when($this->selectedUniversityId, function ($q) {
                $q->where('university_id', $this->selectedUniversityId);
            })
            ->orderBy('name', 'asc')
            ->paginate(10);

        return view('livewire.superadmin.components.admin-table', [
            'admins' => $admins,
            'universities' => University::orderBy('name', 'asc')->get()
        ]);
    }
}