<?php

namespace App\Livewire\Siswa\Components\Materi;

use App\Mail\CourseCompletedMail;
use App\Models\Classes;
use App\Models\LearningLayout;
use App\Models\Material;
use App\Models\MaterialProgress;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use Throwable;

class ViewMaterial extends Component
{
    public Material $material;
    public string $renderedContent = '';
    public ?int $classId = null;
    public bool $isLastMaterial = false;

    public function mount(
        Material $material,
        string $renderedContent = '',
        ?int $classId = null,
        ?bool $isLastMaterial = null
    ): void {
        $this->material = $material;
        $this->renderedContent = $renderedContent;
        $this->classId = $classId ?? session('active_class_id') ?? session('siswa_active_class_id');

        if ($isLastMaterial !== null) {
            $this->isLastMaterial = $isLastMaterial;
        } else {
            $this->isLastMaterial = $this->checkIfLastItem();
        }
    }

    protected function checkIfLastItem(): bool
    {
        if (!$this->classId) {
            return false;
        }

        $lastLayout = LearningLayout::where('class_id', $this->classId)
            ->orderBy('order_position', 'asc')
            ->get()
            ->last();

        if (!$lastLayout) {
            return false;
        }

        return ($lastLayout->learnable_type === Material::class || $lastLayout->learnable_type === 'App\Models\Material')
            && (int) $lastLayout->learnable_id === (int) $this->material->id;
    }

    protected function hasCompletedAllLayouts(int $userId, int $classId): bool
    {
        $layouts = LearningLayout::where('class_id', $classId)
            ->orderBy('order_position', 'asc')
            ->get();

        if ($layouts->isEmpty()) {
            return false;
        }

        foreach ($layouts as $layout) {
            if ($layout->learnable_type === Material::class || $layout->learnable_type === 'App\Models\Material') {
                $done = MaterialProgress::where('user_id', $userId)
                    ->where(function ($q) {
                        $q->where('learnable_type', Material::class)
                            ->orWhere('learnable_type', 'App\Models\Material');
                    })
                    ->where('learnable_id', $layout->learnable_id)
                    ->where('is_completed', true)
                    ->exists();

                if (!$done) {
                    return false;
                }
            } elseif ($layout->learnable_type === Quiz::class || $layout->learnable_type === 'App\Models\Quiz') {
                $quiz = $layout->learnable;

                $passedAttempt = QuizAttempt::where('user_id', $userId)
                    ->where('quiz_id', $layout->learnable_id)
                    ->latest()
                    ->first();

                $isPassed = $passedAttempt
                    && $quiz
                    && ($passedAttempt->is_passed || $passedAttempt->score >= $quiz->passing_score)
                    && ($passedAttempt->grading_status ?? 'graded') !== 'pending';

                $completedByClick = MaterialProgress::where('user_id', $userId)
                    ->where(function ($q) {
                        $q->where('learnable_type', Quiz::class)
                            ->orWhere('learnable_type', 'App\Models\Quiz');
                    })
                    ->where('learnable_id', $layout->learnable_id)
                    ->where('is_completed', true)
                    ->exists();

                if (!$isPassed && !$completedByClick) {
                    return false;
                }
            }
        }

        return true;
    }

    protected function sendCourseCompletedMailOnce(User $user, Classes $class): void
    {
        if (empty($user->email)) {
            return;
        }

        $lockKey = "course_completed_mail_sent:user_{$user->id}:class_{$class->id}";

        if (Cache::has($lockKey)) {
            return;
        }

        try {
            Mail::to($user->email)->send(new CourseCompletedMail($user, $class));
            Cache::forever($lockKey, now()->toDateTimeString());
        } catch (Throwable $e) {
            Log::error("Gagal mengirim email penyelesaian materi [User: {$user->id}, Class: {$class->id}]: " . $e->getMessage());
        }
    }

    public function completeAndNext()
    {
        $user = Auth::user();

        if (!$user) {
            return;
        }

        MaterialProgress::updateOrCreate(
            [
                'user_id' => $user->id,
                'learnable_type' => Material::class,
                'learnable_id' => $this->material->id,
            ],
            [
                'is_completed' => true,
                'completed_at' => now(),
            ]
        );

        if ($this->isLastMaterial || $this->checkIfLastItem()) {
            if ($this->classId && $this->hasCompletedAllLayouts($user->id, $this->classId)) {
                $class = Classes::find($this->classId);
                if ($class) {
                    $this->sendCourseCompletedMailOnce($user, $class);
                }
            }

            session()->flash('success', 'Selamat! Anda telah menyelesaikan semua materi pembelajaran.');
            return $this->redirect(route('siswa.dashboard'), navigate: true);
        }

        $this->dispatch('material-completed-next');
    }

    public function render()
    {
        return view('livewire.siswa.components.materi.view-material');
    }
}