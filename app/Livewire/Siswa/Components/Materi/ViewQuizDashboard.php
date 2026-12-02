<?php

namespace App\Livewire\Siswa\Components\Materi;

use Livewire\Component;
use App\Models\LearningLayout;
use App\Models\MaterialProgress;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizAttemptAnswer;
use Illuminate\Support\Facades\Auth;

class ViewQuizDashboard extends Component
{
    public Quiz $quiz;
    public ?QuizAttempt $lastAttempt = null;
    public int $cooldownSeconds = 0;
    public array $essayEvaluations = [];
    public array $questionReviews = [];
    public bool $hasPendingEssay = false;
    public bool $isLastModuleItem = false;
    public ?int $nextLayoutId = null;
    public bool $hasNoQuestions = false;

    public function mount(
        Quiz $quiz,
        ?QuizAttempt $lastAttempt = null,
        ?bool $isLastModuleItem = null,
        ?int $nextLayoutId = null
    ) {
        // Pastikan relasi questions dan options dimuat dengan aman
        $this->quiz = $quiz;
        if (!$this->quiz->relationLoaded('questions')) {
            $this->quiz->load(['questions.options']);
        } else {
            foreach ($this->quiz->questions as $question) {
                if (!$question->relationLoaded('options')) {
                    $question->load('options');
                }
            }
        }

        $this->hasNoQuestions = $this->quiz->questions->count() === 0;

        $this->lastAttempt = $lastAttempt ?? QuizAttempt::where('user_id', Auth::id())
            ->where('quiz_id', $this->quiz->id)
            ->latest()
            ->first();

        $this->resolveLearningLayoutPosition($isLastModuleItem, $nextLayoutId);
        $this->loadEvaluationDetails();
        $this->calculateCooldown();
    }

    public function resolveLearningLayoutPosition(?bool $overrideIsLast = null, ?int $overrideNextId = null): void
    {
        if ($overrideNextId !== null) {
            $this->nextLayoutId = $overrideNextId;
            $this->isLastModuleItem = false;
            return;
        }

        if ($overrideIsLast !== null) {
            $this->isLastModuleItem = $overrideIsLast;
            $this->nextLayoutId = null;
            return;
        }

        $activeClassId = session('active_class_id') ?? session('siswa_active_class_id');

        $layoutQuery = LearningLayout::where('learnable_id', $this->quiz->id)
            ->where(function ($q) {
                $q->where('learnable_type', Quiz::class)
                    ->orWhere('learnable_type', 'App\Models\Quiz');
            });

        if ($activeClassId) {
            $layoutQuery->where('class_id', $activeClassId);
        }

        $currentLayout = $layoutQuery->first();

        if (!$currentLayout) {
            $this->isLastModuleItem = false;
            $this->nextLayoutId = null;
            return;
        }

        $orderedLayouts = LearningLayout::where('class_id', $currentLayout->class_id)
            ->orderBy('order_position', 'asc')
            ->get();

        $currentIndex = $orderedLayouts->search(fn($item) => (int) $item->id === (int) $currentLayout->id);

        if ($currentIndex !== false && isset($orderedLayouts[$currentIndex + 1])) {
            $this->nextLayoutId = (int) $orderedLayouts[$currentIndex + 1]->id;
            $this->isLastModuleItem = false;
        } else {
            $this->nextLayoutId = null;
            $this->isLastModuleItem = true;
        }
    }

    public function loadEvaluationDetails(): void
    {
        $this->essayEvaluations = [];
        $this->questionReviews = [];
        $this->hasPendingEssay = false;

        if (!$this->lastAttempt) {
            return;
        }

        $answersByQuestion = QuizAttemptAnswer::where('quiz_attempt_id', $this->lastAttempt->id)
            ->get()
            ->keyBy('question_id');

        foreach ($this->quiz->questions as $question) {
            $ans = $answersByQuestion->get($question->id);
            $maxPoints = (int) ($question->points ?? 10);

            // Ambil koleksi options dengan aman (mencegah null)
            $options = $question->options ?? collect();

            if ($question->type === 'essay') {
                $isPending = !$ans || ($ans->grading_status ?? 'graded') === 'pending' || is_null($ans->score_given);

                if ($isPending) {
                    $this->hasPendingEssay = true;
                }

                $this->essayEvaluations[] = [
                    'question_text' => $question->question_text,
                    'max_points' => $maxPoints,
                    'answer_text' => $ans?->answer_text,
                    'score_given' => $ans?->score_given,
                    'feedback' => $ans?->feedback,
                    'is_pending' => $isPending,
                ];

                $this->questionReviews[] = [
                    'type' => 'essay',
                    'question_text' => $question->question_text,
                    'max_points' => $maxPoints,
                    'score_given' => $ans?->score_given,
                    'user_answer_text' => $ans?->answer_text ?: 'Tidak dijawab.',
                    'correct_answer_text' => $question->correct_answer,
                    'feedback' => $ans?->feedback,
                    'is_correct' => !$isPending && ((int) ($ans?->score_given ?? 0) >= ceil($maxPoints * 0.7)),
                    'is_pending' => $isPending,
                ];
            } else {
                $selectedOptionId = $ans?->answer_text ? (int) $ans->answer_text : null;
                $selectedOption = $selectedOptionId
                    ? $options->firstWhere('id', $selectedOptionId)
                    : null;
                $correctOption = $options->firstWhere('is_correct', true);
                $isCorrect = $selectedOption && $correctOption && (int) $selectedOption->id === (int) $correctOption->id;

                $this->questionReviews[] = [
                    'type' => 'multiple_choice',
                    'question_text' => $question->question_text,
                    'max_points' => $maxPoints,
                    'score_given' => $ans?->score_given ?? ($isCorrect ? $maxPoints : 0),
                    'user_answer_text' => $selectedOption?->option_text ?? 'Tidak dijawab.',
                    'correct_answer_text' => $correctOption?->option_text,
                    'feedback' => $ans?->feedback,
                    'is_correct' => $isCorrect,
                    'is_pending' => false,
                ];
            }
        }

        if (($this->lastAttempt->grading_status ?? 'graded') === 'pending') {
            $this->hasPendingEssay = true;
        }
    }

    public function calculateCooldown(): void
    {
        if (
            !$this->hasNoQuestions &&
            $this->lastAttempt &&
            !$this->lastAttempt->is_passed &&
            !$this->hasPendingEssay &&
            $this->lastAttempt->completed_at
        ) {
            $secondsSinceCompletion = (int) $this->lastAttempt->completed_at->diffInSeconds(now());
            $this->cooldownSeconds = max(0, 120 - $secondsSinceCompletion);
        } else {
            $this->cooldownSeconds = 0;
        }
    }

    protected function markEmptyQuizCompletedIfNeeded(): void
    {
        if ($this->hasNoQuestions && Auth::check()) {
            MaterialProgress::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'learnable_type' => Quiz::class,
                    'learnable_id' => $this->quiz->id,
                ],
                [
                    'is_completed' => true,
                    'completed_at' => now(),
                ]
            );
        }
    }

    public function startQuizRedirect()
    {
        if ($this->hasNoQuestions) {
            return;
        }

        $this->calculateCooldown();

        if ($this->cooldownSeconds > 0) {
            session()->flash('error', 'Silakan tunggu masa cooldown selesai.');
            return;
        }

        return redirect()->route('siswa.quiz.take', ['quiz' => $this->quiz->id]);
    }

    public function goToNextItem()
    {
        $this->markEmptyQuizCompletedIfNeeded();
        $this->dispatch('quiz-next-step', nextLayoutId: $this->nextLayoutId);

        if ($this->nextLayoutId) {
            return $this->redirect(route('siswa.materi', ['layout' => $this->nextLayoutId]), navigate: true);
        }

        return $this->redirect(route('siswa.dashboard'), navigate: true);
    }

    public function backToDashboard()
    {
        $this->markEmptyQuizCompletedIfNeeded();
        return $this->redirect(route('siswa.dashboard'), navigate: true);
    }

    public function render()
    {
        $this->calculateCooldown();

        return view('livewire.siswa.components.materi.view-quiz-dashboard');
    }
}