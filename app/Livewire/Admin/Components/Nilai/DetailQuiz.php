<?php

namespace App\Livewire\Admin\Components\Nilai;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;

class DetailQuiz extends Component
{
    use WithPagination;

    protected string $paginationTheme = 'tailwind';

    public int $quizId;
    public string $search = '';

    public ?int $editingAttemptId = null;
    public int $newScore = 0;
    public bool $showEditModal = false;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function openEditModal(int $attemptId, int $currentScore): void
    {
        $this->editingAttemptId = $attemptId;
        $this->newScore = $currentScore;
        $this->showEditModal = true;
    }

    public function closeEditModal(): void
    {
        $this->showEditModal = false;
        $this->editingAttemptId = null;
    }

    public function updateScore(): void
    {
        $this->validate([
            'newScore' => 'required|integer|min:0|max:100',
        ]);

        $quiz = Quiz::findOrFail($this->quizId);
        $isPassed = $this->newScore >= $quiz->passing_score;

        $attempt = QuizAttempt::findOrFail($this->editingAttemptId);
        $attempt->update([
            'score' => $this->newScore,
            'is_passed' => $isPassed,
        ]);

        $this->closeEditModal();
        session()->flash('success_update', 'Nilai berhasil diperbarui dan status kelulusan dihitung secara otomatis.');
    }

    public function render()
    {
        $quiz = Quiz::with('class')->findOrFail($this->quizId);

        $userIdsWithAttempts = QuizAttempt::where('quiz_id', $this->quizId)
            ->pluck('user_id')
            ->unique();

        $paginatedUsers = User::whereIn('id', $userIdsWithAttempts)
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '\%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->paginate(5);

        $userGroups = collect($paginatedUsers->items())->map(function ($user) use ($quiz) {
            $allAttempts = QuizAttempt::where('quiz_id', $this->quizId)
                ->where('user_id', $user->id)
                ->get();

            $highestAttempt = $allAttempts->sortByDesc('score')->first();
            $latestAttempt = $allAttempts->sortByDesc('completed_at')->first();

            $orderedAttempts = collect();

            if ($highestAttempt) {
                $orderedAttempts->push($highestAttempt);
            }

            if ($latestAttempt && $latestAttempt->id !== $highestAttempt->id) {
                $orderedAttempts->push($latestAttempt);
            }

            $remainingAttempts = $allAttempts->reject(function ($att) use ($highestAttempt, $latestAttempt) {
                return $att->id === $highestAttempt->id || ($latestAttempt && $att->id === $latestAttempt->id);
            })->sortByDesc('completed_at');

            $orderedAttempts = $orderedAttempts->merge($remainingAttempts);

            return [
                'user' => $user,
                'attempts' => $orderedAttempts,
                'highest_score' => $highestAttempt->score ?? 0,
                'highest_attempt_id' => $highestAttempt->id ?? null,
                'latest_attempt_id' => $latestAttempt->id ?? null,
                'total_attempts' => $allAttempts->count(),
            ];
        });

        return view('livewire.admin.components.nilai.detail-quiz', [
            'quiz' => $quiz,
            'userGroups' => $userGroups,
            'paginatedUsers' => $paginatedUsers,
        ]);
    }
}