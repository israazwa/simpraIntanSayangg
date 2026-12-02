<?php

namespace App\Livewire\Siswa\Components\Vr;

use Illuminate\Support\Str;
use Livewire\Component;

class ModuleStepList extends Component
{
    public array $preparedSteps = [];

    public function mount(array $steps = []): void
    {
        $this->preparedSteps = collect($steps)->map(function ($step) {
            $step['rendered_html'] = Str::markdown(
                (string) ($step['markdown_content'] ?? ($step['description'] ?? '')),
                [
                    'html_input' => 'strip',
                    'allow_unsafe_links' => false,
                ]
            );
            return $step;
        })->values()->all();
    }

    public function render()
    {
        return view('livewire.siswa.components.vr.module-step-list');
    }
}