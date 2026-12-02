<?php

namespace App\Livewire\Siswa\Quiz\Components;

use App\Models\Question;
use Livewire\Component;

class SoalCard extends Component
{
    public $questionId;
    public int $index;
    public $userAnswer;
    public bool $isDoubtful = false;

    public function updatedQuestionId($value)
    {
        $this->questionId = $value;
    }

    public function selectOption($optionId)
    {
        $this->userAnswer = $optionId;
        $this->dispatch('save-answer', questionId: $this->questionId, value: $optionId)->to('siswa.kerjakan-quiz');
    }

    public function updatedUserAnswer($value)
    {
        $question = Question::find($this->questionId);
        if ($question && $question->type === 'essay') {
            $this->dispatch('save-answer', questionId: $this->questionId, value: $value)->to('siswa.kerjakan-quiz');
        }
    }

    public function render()
    {
        $question = Question::with('options')->find($this->questionId);

        return view('livewire.siswa.quiz.components.soal-card', [
            'question' => $question
        ]);
    }
}