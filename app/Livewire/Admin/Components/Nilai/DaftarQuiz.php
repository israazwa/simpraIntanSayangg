<?php

namespace App\Livewire\Admin\Components\Nilai;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Quiz;

class DaftarQuiz extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $quizzes = Quiz::with('class')
            ->withCount(['questions', 'attempts'])
            ->withAvg('attempts', 'score')
            ->when($this->search, function ($query) {
                $query->where('title', 'like', '%' . $this->search . '%')
                    ->orWhere('type', 'like', '%' . $this->search . '%')
                    ->orWhereHas('class', function ($q) {
                        $q->where('name', 'like', '%' . $this->search . '%');
                    });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.components.nilai.daftar-quiz', [
            'quizzes' => $quizzes
        ]);
    }
}