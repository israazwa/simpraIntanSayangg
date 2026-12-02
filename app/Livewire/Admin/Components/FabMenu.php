<?php

namespace App\Livewire\Admin\Components;

use App\Models\Quiz;
use Livewire\Component;
use Livewire\Attributes\On;

class FabMenu extends Component
{
    public $activeClassId = null;

    public function mount($activeClassId = null)
    {
        $this->activeClassId = $activeClassId ?? session('active_class_id');
    }

    #[On('refresh-fab')]
    #[On('refresh-materi-page')]
    #[On('quiz-deleted')]
    #[On('quiz-created')]
    #[On('material-deleted')]
    #[On('material-created')]
    public function refreshMenu(): void
    {
        $this->activeClassId = session('active_class_id');
    }

    public function render()
    {
        $activeId = $this->activeClassId ?? session('active_class_id');

        $hasPretest = false;
        $hasPosttest = false;

        if ($activeId) {
            $hasPretest = Quiz::where('class_id', $activeId)->where('type', 'pretest')->exists();
            $hasPosttest = Quiz::where('class_id', $activeId)->where('type', 'posttest')->exists();
        }

        return view('livewire.admin.components.fab-menu', [
            'hasPretest' => $hasPretest,
            'hasPosttest' => $hasPosttest,
        ]);
    }
}