<?php

namespace App\Livewire\Superadmin\Components\VrSetting;

use App\Models\VrModule;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class ModuleList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterStatus = '';

    public bool $isDeleteOpen = false;
    public ?int $deletingModuleId = null;
    public string $deletingModuleTitle = '';
    public string $verificationCode = '';
    public string $userVerificationInput = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilterStatus(): void
    {
        $this->resetPage();
    }

    #[On('refresh-vr-modules')]
    public function refreshList(): void
    {
    }

    public function toggleActive(int $moduleId): void
    {
        Gate::authorize('access-superadmin');

        $module = VrModule::findOrFail($moduleId);
        $module->update(['is_active' => !$module->is_active]);

        $statusText = $module->is_active ? 'diaktifkan' : 'dinonaktifkan';
        $this->dispatch('toast-notification', [
            'type' => 'success',
            'message' => "Modul \"{$module->title}\" berhasil {$statusText}.",
        ]);
    }

    public function openDeleteModal(int $moduleId): void
    {
        Gate::authorize('access-superadmin');

        $module = VrModule::findOrFail($moduleId);
        $this->deletingModuleId = $module->id;
        $this->deletingModuleTitle = $module->title;
        $this->generateNewCode();
        $this->isDeleteOpen = true;
    }

    public function generateNewCode(): void
    {
        if ($this->deletingModuleId) {
            $this->verificationCode = strtoupper(Str::random(4));
            $this->userVerificationInput = '';
            $this->resetValidation('userVerificationInput');
        }
    }

    public function closeDeleteModal(): void
    {
        $this->isDeleteOpen = false;
        $this->deletingModuleId = null;
        $this->deletingModuleTitle = '';
        $this->verificationCode = '';
        $this->userVerificationInput = '';
        $this->resetValidation();
    }

    public function deleteModule(): void
    {
        Gate::authorize('access-superadmin');

        if (strtoupper(trim($this->userVerificationInput)) !== $this->verificationCode) {
            $this->addError('userVerificationInput', 'Kode verifikasi tidak cocok.');
            return;
        }

        $module = VrModule::findOrFail($this->deletingModuleId);
        $title = $module->title;
        $module->delete();

        $this->closeDeleteModal();
        $this->dispatch('toast-notification', [
            'type' => 'success',
            'message' => "Modul VR \"{$title}\" beserta seluruh step berhasil dihapus.",
        ]);
    }

    public function render()
    {
        $modules = VrModule::query()
            ->withCount('steps')
            ->when($this->search !== '', function ($q) {
                $q->where(function ($sub) {
                    $sub->where('title', 'like', "%{$this->search}%")
                        ->orWhere('description', 'like', "%{$this->search}%")
                        ->orWhere('vr_url', 'like', "%{$this->search}%");
                });
            })
            ->when($this->filterStatus !== '', function ($q) {
                $q->where('is_active', $this->filterStatus === '1');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.superadmin.components.vr-setting.module-list', [
            'modules' => $modules,
        ]);
    }
}