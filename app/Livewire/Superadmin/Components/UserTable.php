<?php

namespace App\Livewire\Superadmin\Components;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use App\Services\DashboardStatsService;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class UserTable extends Component
{
    use WithPagination;

    public string $search = '';
    public string $roleFilter = '';
    public string $sortField = 'created_at';
    public string $sortDirection = 'desc';

    // State untuk Modal Delete & Verification Code
    public bool $isDeleteOpen = false;
    public ?int $deletingUserId = null;
    public string $deletingUserName = '';
    public string $verificationCode = '';
    public string $userVerificationInput = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedRoleFilter(): void
    {
        $this->resetPage();
    }

    public function sortBy(string $field): void
    {
        if (in_array($field, ['name', 'email', 'role', 'created_at'])) {
            $this->sortDirection = ($this->sortField === $field && $this->sortDirection === 'asc') ? 'desc' : 'asc';
            $this->sortField = $field;
        }
    }

    public function confirmDeleteUser(int $userId): void
    {
        Gate::authorize('access-superadmin');

        if ($userId === Auth::id()) {
            $this->dispatch('toast-notification', ['type' => 'danger', 'message' => 'Anda tidak bisa menghapus akun sendiri!']);
            return;
        }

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

    public function deleteUser(DashboardStatsService $statsService): void
    {
        Gate::authorize('access-superadmin');

        if ($this->deletingUserId === Auth::id()) {
            $this->dispatch('toast-notification', ['type' => 'danger', 'message' => 'Anda tidak bisa menghapus akun sendiri!']);
            return;
        }

        if (strtoupper(trim($this->userVerificationInput)) !== $this->verificationCode) {
            $this->addError('userVerificationInput', 'Kode verifikasi tidak cocok atau telah kedaluwarsa!');
            return;
        }

        User::where('id', $this->deletingUserId)->delete();
        $statsService->clearCache();

        $this->isDeleteOpen = false;
        $this->deletingUserId = null;
        $this->deletingUserName = '';
        $this->verificationCode = '';
        $this->userVerificationInput = '';

        $this->dispatch('toast-notification', ['type' => 'success', 'message' => 'User berhasil dihapus.']);
        $this->dispatch('refresh-dashboard');
    }

    public function render()
    {
        $users = User::query()
            ->when($this->search, fn($q) => $q->where(function ($sub) {
                $sub->where('name', 'like', "%{$this->search}%")
                    ->orWhere('email', 'like', "%{$this->search}%");
            }))
            // Filter gabungan dosen/admin atau role lain
            ->when($this->roleFilter, function ($q) {
                if ($this->roleFilter === 'dosen_admin') {
                    $q->whereIn('role', ['dosen', 'admin']);
                } else {
                    $q->where('role', $this->roleFilter);
                }
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10);

        return view('livewire.superadmin.components.user-table', ['users' => $users]);
    }
}