<?php

namespace App\Livewire\Siswa\Quiz\Components;

use Livewire\Component;

class NavigationGrid extends Component
{
    public $questions;
    public int $currentIndex = 0;
    public array $answers = [];
    public array $doubtful = [];

    public function selectQuestion($index)
    {
        $this->currentIndex = $index;
        $this->dispatch('go-to-question', index: $index)->to('siswa.kerjakan-quiz');
    }

    public function render()
    {
        return view('livewire.siswa.quiz.components.navigation-grid');
    }
}