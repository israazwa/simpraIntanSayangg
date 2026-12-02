<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

#[Layout('layouts.admin')]
class Nilai extends Component
{
    use WithPagination;

    public string $activeTab = 'overview';
    public ?int $selectedQuizId = null;
    public ?int $selectedAttemptId = null;

    protected $queryString = [
        'activeTab' => ['except' => 'overview'],
        'selectedQuizId' => ['except' => null],
        'selectedAttemptId' => ['except' => null],
    ];

    public function selectQuiz(int $quizId)
    {
        $this->selectedQuizId = $quizId;
        $this->activeTab = 'quiz-detail';
    }

    public function selectAttempt(int $attemptId)
    {
        $this->selectedAttemptId = $attemptId;
        $this->activeTab = 'jawaban-detail';
    }

    public function backToOverview()
    {
        $this->activeTab = 'overview';
        $this->selectedQuizId = null;
        $this->selectedAttemptId = null;
    }

    public function render()
    {
        return view('livewire.admin.nilai');
    }
}