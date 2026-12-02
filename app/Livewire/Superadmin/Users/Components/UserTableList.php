<?php

namespace App\Livewire\Superadmin\Users\Components;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;
use App\Models\User;
use App\Models\QuizAttempt;
use App\Models\PracticalEvaluation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class UserTableList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterRole = '';

    #[On('user-created')]
    public function refreshList()
    {
        $this->resetPage();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    /**
     * Hapus Pengguna Hingga Akar-Akarnya (Cascade Delete Seluruh Data Relasi)
     */
    public function deleteUserRoot(int $userId)
    {
        if ($userId === auth::id()) {
            session()->flash('error_table', 'Anda tidak dapat menghapus akun Anda sendiri.');
            return;
        }

        DB::transaction(function () use ($userId) {
            $user = User::findOrFail($userId);

            // 1. Hapus pengerjaan kuis & jawaban
            QuizAttempt::where('user_id', $userId)->delete();

            // 2. Hapus evaluasi praktik manual (mahasiswa & dosen penilai)
            PracticalEvaluation::where('user_id', $userId)->orWhere('dosen_id', $userId)->delete();

            // 3. Detach dari relasi kelas
            $user->enrolledClasses()->detach();

            // 4. Hapus data pengguna utama
            $user->delete();
        });

        session()->flash('success_table', 'User beserta seluruh riwayat nilai, kuis, dan relasi kelas berhasil dihapus hingga akar-akarnya.');
    }

    public function render()
    {
        $users = User::with(['enrolledClasses'])
            ->when($this->search, function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%');
            })
            ->when($this->filterRole, function ($q) {
                $q->where('role', $this->filterRole);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.superadmin.users.components.user-table-list', [
            'users' => $users,
        ]);
    }
}