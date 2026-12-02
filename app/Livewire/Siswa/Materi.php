<?php

namespace App\Livewire\Siswa;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use App\Models\LearningLayout;
use App\Models\MaterialProgress;
use App\Models\QuizAttempt;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\Classes;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.materi')]
class Materi extends Component
{
    public ?Classes $activeClass = null;

    #[Url(as: 'layout', except: null)]
    public ?int $activeLayoutId = null;

    public array $completedLayoutIds = [];
    public array $unlockedLayoutIds = [];
    public ?QuizAttempt $lastAttempt = null;

    public function mount(): void
    {
        $activeClassId = session('active_class_id') ?? session('siswa_active_class_id');

        if (!$activeClassId) {
            $this->activeClass = Classes::where('is_active', true)->first();
        } else {
            $this->activeClass = Classes::find($activeClassId);
        }

        $this->evaluateProgress();

        if (!empty($this->unlockedLayoutIds)) {
            if (!$this->activeLayoutId || !in_array((int) $this->activeLayoutId, array_map('intval', $this->unlockedLayoutIds), true)) {
                $this->activeLayoutId = (int) end($this->unlockedLayoutIds);
            }
            $this->loadLastAttempt();
        }
    }

    public function evaluateProgress(): void
    {
        if (!$this->activeClass) {
            return;
        }

        $userId = Auth::id();
        $layouts = LearningLayout::where('class_id', $this->activeClass->id)
            ->orderBy('order_position', 'asc')
            ->get();

        $this->completedLayoutIds = [];
        $this->unlockedLayoutIds = [];

        $canUnlockNext = true;

        foreach ($layouts as $layout) {
            if ($canUnlockNext) {
                $this->unlockedLayoutIds[] = (int) $layout->id;
            }

            $isCompleted = false;

            if ($layout->learnable_type === Material::class || $layout->learnable_type === 'App\Models\Material') {
                $isCompleted = MaterialProgress::where('user_id', $userId)
                    ->where(function ($query) {
                        $query->where('learnable_type', Material::class)
                            ->orWhere('learnable_type', 'App\Models\Material');
                    })
                    ->where('learnable_id', $layout->learnable_id)
                    ->where('is_completed', true)
                    ->exists();
            } elseif ($layout->learnable_type === Quiz::class || $layout->learnable_type === 'App\Models\Quiz') {
                $quiz = $layout->learnable;

                $attempt = QuizAttempt::where('user_id', $userId)
                    ->where('quiz_id', $layout->learnable_id)
                    ->latest()
                    ->first();

                $passedByAttempt = $attempt
                    && $quiz
                    && ($attempt->is_passed || $attempt->score >= $quiz->passing_score)
                    && ($attempt->grading_status ?? 'graded') !== 'pending';

                $completedEmptyQuizByClick = MaterialProgress::where('user_id', $userId)
                    ->where(function ($query) {
                        $query->where('learnable_type', Quiz::class)
                            ->orWhere('learnable_type', 'App\Models\Quiz');
                    })
                    ->where('learnable_id', $layout->learnable_id)
                    ->where('is_completed', true)
                    ->exists();

                if ($passedByAttempt || $completedEmptyQuizByClick) {
                    $isCompleted = true;
                }
            }

            if ($isCompleted) {
                $this->completedLayoutIds[] = (int) $layout->id;
            } else {
                $canUnlockNext = false;
            }
        }
    }

    #[On('quiz-next-step')]
    public function handleQuizNextStep(?int $nextLayoutId = null): void
    {
        $this->evaluateProgress();

        $unlocked = array_map('intval', $this->unlockedLayoutIds);

        if ($nextLayoutId && in_array((int) $nextLayoutId, $unlocked, true)) {
            $this->activeLayoutId = (int) $nextLayoutId;
            $this->loadLastAttempt();
            $this->dispatch('close-mobile-aside');
            $this->dispatch('scroll-to-top');
            return;
        }

        $currentIndex = array_search((int) $this->activeLayoutId, $unlocked, true);
        if ($currentIndex !== false && isset($unlocked[$currentIndex + 1])) {
            $this->activeLayoutId = (int) $unlocked[$currentIndex + 1];
            $this->loadLastAttempt();
            $this->dispatch('close-mobile-aside');
            $this->dispatch('scroll-to-top');
            return;
        }

        $this->redirect(route('siswa.dashboard'), navigate: true);
    }

    public function selectLayout(int $layoutId): void
    {
        if (in_array((int) $layoutId, array_map('intval', $this->unlockedLayoutIds), true)) {
            $this->activeLayoutId = (int) $layoutId;
            $this->loadLastAttempt();
            $this->dispatch('close-mobile-aside');
            $this->dispatch('scroll-to-top');
        }
    }

    public function loadLastAttempt(): void
    {
        if (!$this->activeLayoutId) {
            $this->lastAttempt = null;
            return;
        }

        $layout = LearningLayout::find($this->activeLayoutId);

        if ($layout && ($layout->learnable_type === Quiz::class || $layout->learnable_type === 'App\Models\Quiz')) {
            $this->lastAttempt = QuizAttempt::where('user_id', Auth::id())
                ->where('quiz_id', $layout->learnable_id)
                ->latest()
                ->first();
        } else {
            $this->lastAttempt = null;
        }
    }
    #[On('material-completed-next')]
    public function handleMaterialCompletedNext(): void
    {
        $this->evaluateProgress();

        $unlocked = array_map('intval', $this->unlockedLayoutIds);
        $currentIndex = array_search((int) $this->activeLayoutId, $unlocked, true);

        if ($currentIndex !== false && isset($unlocked[$currentIndex + 1])) {
            $this->activeLayoutId = (int) $unlocked[$currentIndex + 1];
            $this->loadLastAttempt();
            $this->dispatch('close-mobile-aside');
            $this->dispatch('scroll-to-top');
            return;
        }

        $this->redirect(route('siswa.dashboard'), navigate: true);
    }
    public function completeAndNext(): void
    {
        if (!$this->activeLayoutId) {
            return;
        }

        $layout = LearningLayout::find($this->activeLayoutId);

        if ($layout && ($layout->learnable_type === Material::class || $layout->learnable_type === 'App\Models\Material')) {
            MaterialProgress::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'learnable_type' => $layout->learnable_type,
                    'learnable_id' => $layout->learnable_id,
                ],
                [
                    'is_completed' => true,
                    'completed_at' => now(),
                ]
            );

            $this->evaluateProgress();

            $unlocked = array_map('intval', $this->unlockedLayoutIds);
            $currentIndex = array_search((int) $this->activeLayoutId, $unlocked, true);
            if ($currentIndex !== false && isset($unlocked[$currentIndex + 1])) {
                $this->activeLayoutId = (int) $unlocked[$currentIndex + 1];
            }

            $this->loadLastAttempt();
            $this->dispatch('scroll-to-top');
        }
    }

    public function startQuizRedirect()
    {
        if (!$this->activeLayoutId) {
            return;
        }

        $layout = LearningLayout::find($this->activeLayoutId);

        if ($layout && ($layout->learnable_type === Quiz::class || $layout->learnable_type === 'App\Models\Quiz')) {
            $this->redirect(route('siswa.quiz.take', ['quiz' => $layout->learnable_id]), navigate: true);
        }
    }

    public function render()
    {
        $layouts = [];
        $activeLayout = null;
        $renderedContent = '';

        if ($this->activeClass) {
            $layouts = LearningLayout::where('class_id', $this->activeClass->id)
                ->with('learnable')
                ->orderBy('order_position', 'asc')
                ->get();

            if ($this->activeLayoutId) {
                $activeLayout = LearningLayout::with('learnable')->find($this->activeLayoutId);

                if ($activeLayout && ($activeLayout->learnable_type === Material::class || $activeLayout->learnable_type === 'App\Models\Material')) {
                    $rawText = $activeLayout->learnable->content ?? '';
                    $renderedContent = Str::markdown($rawText);
                }
            }
        }

        $completedCount = count($this->completedLayoutIds);

        return view('livewire.siswa.materi', [
            'layouts' => $layouts,
            'activeLayout' => $activeLayout,
            'renderedContent' => $renderedContent,
            'completedCount' => $completedCount,
        ]);
    }
}