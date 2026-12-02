<?php

namespace App\Livewire\Superadmin\Components\VrSetting;

use App\Models\VrModule;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Component;

class VrPreviewPanel extends Component
{
    public ?int $selectedModuleId = null;

    public function mount(): void
    {
        Gate::authorize('access-superadmin');
        $first = VrModule::orderBy('id', 'asc')->first();
        $this->selectedModuleId = $first?->id;
    }

    #[On('refresh-vr-modules')]
    public function refreshPreview(): void
    {
        if (!$this->selectedModuleId || !VrModule::where('id', $this->selectedModuleId)->exists()) {
            $this->selectedModuleId = VrModule::orderBy('id', 'asc')->value('id');
        }
    }

    #[On('select-vr-preview')]
    public function selectModule(int $moduleId): void
    {
        $this->selectedModuleId = $moduleId;
    }

    public function render()
    {
        $modules = VrModule::orderBy('id', 'asc')->get();
        $activeModule = $this->selectedModuleId
            ? VrModule::with('steps')->find($this->selectedModuleId)
            : $modules->first();

        $preparedSteps = $activeModule
            ? $activeModule->steps->map(fn($step) => [
                'number' => (int) $step->step_number,
                'title' => $step->title,
                'rendered_html' => Str::markdown((string) $step->markdown_content, [
                    'html_input' => 'strip',
                    'allow_unsafe_links' => false,
                ]),
            ])->values()->all()
            : [];

        return view('livewire.superadmin.components.vr-setting.vr-preview-panel', [
            'modules' => $modules,
            'activeModule' => $activeModule,
            'preparedSteps' => $preparedSteps,
        ]);
    }
}