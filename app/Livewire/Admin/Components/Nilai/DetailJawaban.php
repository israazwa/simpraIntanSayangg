<?php

namespace App\Livewire\Admin\Components\Nilai;

use Livewire\Component;
use App\Models\QuizAttempt;

class DetailJawaban extends Component
{
    public int $attemptId;

    public function render()
    {
        $attempt = QuizAttempt::with(['user', 'quiz.class', 'answers.question.options'])
            ->findOrFail($this->attemptId);

        return view('livewire.admin.components.nilai.detail-jawaban', [
            'attempt' => $attempt
        ]);
    }
}