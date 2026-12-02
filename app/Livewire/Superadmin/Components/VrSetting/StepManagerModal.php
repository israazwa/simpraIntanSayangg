<?php

namespace App\Livewire\Superadmin\Components\VrSetting;

use App\Models\VrModule;
use App\Models\VrModuleStep;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;

class StepManagerModal extends Component
{
    public bool $isOpen = false;
    public ?int $moduleId = null;
    public string $moduleTitle = '';

    public ?int $editingStepId = null;
    public int $step_number = 1;
    public string $title = '';
    public string $markdown_content = '';

    #[On('open-vr-step-manager')]
    public function openManager(int $moduleId): void
    {
        Gate::authorize('access-superadmin');

        $module = VrModule::findOrFail($moduleId);
        $this->moduleId = $module->id;
        $this->moduleTitle = $module->title;
        $this->resetStepForm();
        $this->isOpen = true;
    }

    public function resetStepForm(): void
    {
        $this->editingStepId = null;
        $this->title = '';
        $this->markdown_content = '';

        $nextNumber = $this->moduleId
            ? ((int) VrModuleStep::where('vr_module_id', $this->moduleId)->max('step_number') + 1)
            : 1;

        $this->step_number = max(1, $nextNumber);
        $this->resetValidation();
    }

    public function editStep(int $stepId): void
    {
        Gate::authorize('access-superadmin');

        $step = VrModuleStep::where('vr_module_id', $this->moduleId)->findOrFail($stepId);
        $this->editingStepId = $step->id;
        $this->step_number = $step->step_number;
        $this->title = $step->title;
        $this->markdown_content = $step->markdown_content;
        $this->resetValidation();
    }

    public function saveStep(): void
    {
        Gate::authorize('access-superadmin');

        $validated = $this->validate([
            'step_number' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('vr_module_steps', 'step_number')
                    ->where('vr_module_id', $this->moduleId)
                    ->ignore($this->editingStepId),
            ],
            'title' => 'required|string|max:255',
            'markdown_content' => 'required|string',
        ], [
            'step_number.required' => 'Nomor langkah wajib diisi.',
            'step_number.unique' => 'Nomor langkah ini sudah digunakan pada modul ini.',
            'title.required' => 'Judul langkah wajib diisi.',
            'markdown_content.required' => 'Konten panduan Markdown wajib diisi.',
        ]);

        if ($this->editingStepId) {
            $step = VrModuleStep::where('vr_module_id', $this->moduleId)->findOrFail($this->editingStepId);
            $step->update([
                'step_number' => $validated['step_number'],
                'title' => trim($validated['title']),
                'markdown_content' => $validated['markdown_content'],
            ]);
            $msg = "Langkah #{$step->step_number} berhasil diperbarui!";
        } else {
            $step = VrModuleStep::create([
                'vr_module_id' => $this->moduleId,
                'step_number' => $validated['step_number'],
                'title' => trim($validated['title']),
                'markdown_content' => $validated['markdown_content'],
            ]);
            $msg = "Langkah #{$step->step_number} berhasil ditambahkan!";
        }

        $this->resetStepForm();
        $this->dispatch('refresh-vr-modules');
        $this->dispatch('toast-notification', [
            'type' => 'success',
            'message' => $msg,
        ]);
    }

    public function deleteStep(int $stepId): void
    {
        Gate::authorize('access-superadmin');

        DB::transaction(function () use ($stepId) {
            $step = VrModuleStep::where('vr_module_id', $this->moduleId)->findOrFail($stepId);
            $step->delete();

            $remaining = VrModuleStep::where('vr_module_id', $this->moduleId)
                ->orderBy('step_number', 'asc')
                ->get();

            foreach ($remaining as $index => $item) {
                $newNum = $index + 1;
                if ($item->step_number !== $newNum) {
                    $item->update(['step_number' => $newNum]);
                }
            }
        });

        if ($this->editingStepId === $stepId) {
            $this->resetStepForm();
        } else {
            $this->step_number = (int) VrModuleStep::where('vr_module_id', $this->moduleId)->max('step_number') + 1;
        }

        $this->dispatch('refresh-vr-modules');
        $this->dispatch('toast-notification', [
            'type' => 'success',
            'message' => 'Langkah dihapus dan urutan nomor otomatis dirapikan.',
        ]);
    }

    public function closeModal(): void
    {
        $this->isOpen = false;
        $this->moduleId = null;
        $this->moduleTitle = '';
        $this->resetStepForm();
    }

    public function render()
    {
        $steps = $this->moduleId
            ? VrModuleStep::where('vr_module_id', $this->moduleId)->orderBy('step_number', 'asc')->get()
            : collect();

        return view('livewire.superadmin.components.vr-setting.step-manager-modal', [
            'steps' => $steps,
        ]);
    }
}