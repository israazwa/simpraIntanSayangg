<?php

namespace App\Livewire\Siswa;

use App\Models\VrModule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

#[Layout('layouts.app')]
class Vr extends Component
{
    public ?int $selectedModuleId = null;
    public string $vrUrl = '';
    public bool $isVrStarted = false;
    public array $vrModule = [];
    public array $steps = [];

    public array $integratedFlows = [
        [
            'code' => '01',
            'title' => 'VR Anatomy',
            'subtitle' => 'Pahami relasi anatomi',
            'color' => '#8B5CF6',
        ],
        [
            'code' => '02',
            'title' => 'VR Procedure',
            'subtitle' => 'Pelajari urutan prosedur',
            'color' => '#3B5BDB',
        ],
        [
            'code' => '03',
            'title' => 'Simulator Fisik',
            'subtitle' => 'Latih keterampilan tangan',
            'color' => '#EC4899',
        ],
        [
            'code' => '04',
            'title' => 'AI Evaluation',
            'subtitle' => 'Evaluasi berbasis data',
            'color' => '#8B5CF6',
        ],
    ];

    public function mount(): void
    {
        $firstModule = VrModule::where('is_active', true)
            ->orderBy('id', 'asc')
            ->first();

        if ($firstModule) {
            $this->loadModule($firstModule->id);
        }
    }

    public function updatedSelectedModuleId($value): void
    {
        if ($value) {
            $this->isVrStarted = false;
            $this->loadModule((int) $value);
        }
    }

    protected function loadModule(int $moduleId): void
    {
        $module = VrModule::where('is_active', true)
            ->with(['steps' => fn($q) => $q->orderBy('step_number', 'asc')])
            ->find($moduleId);

        if (!$module) {
            return;
        }

        $this->selectedModuleId = $module->id;
        $this->vrUrl = (string) $module->vr_url;
        $this->vrModule = [
            'id' => $module->id,
            'title' => $module->title,
            'description' => $module->description ?? '',
            'materi_url' => $module->materi_url,
        ];

        $this->steps = $module->steps->map(fn($step) => [
            'number' => (int) $step->step_number,
            'title' => $step->title,
            'markdown_content' => (string) $step->markdown_content,
        ])->values()->all();
    }

    #[On('start-vr-session')]
    public function startVr(): void
    {
        if ($this->vrUrl !== '') {
            $this->isVrStarted = true;
        }
    }

    public function render()
    {
        $availableModules = VrModule::where('is_active', true)
            ->orderBy('id', 'asc')
            ->get(['id', 'title']);

        return view('livewire.siswa.vr', [
            'availableModules' => $availableModules,
        ]);
    }
}