<?php

namespace App\Livewire\Admin\Components\Materi;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Quiz;
use App\Models\LearningLayout;

class QuizFormModal extends Component
{
    public bool $isOpen = false;
    public ?int $quizId = null;
    public string $type = 'quiz';
    public string $title = '';
    public ?string $description = '';
    public int $duration_minutes = 15;
    public int $passing_score = 70;

    #[On('open-quiz-modal')]
    public function openModal(?int $id = null, string $defaultType = 'quiz'): void
    {
        $this->resetValidation();
        $this->reset(['title', 'description', 'quizId']);

        $this->type = $defaultType;
        $this->duration_minutes = 15;
        $this->passing_score = 70;

        // Otomatis set judul jika Pre-Test / Post-Test
        if ($this->type === 'pretest') {
            $this->title = 'Pre-Test';
        } elseif ($this->type === 'posttest') {
            $this->title = 'Post-Test';
        }

        if ($id) {
            $quiz = Quiz::findOrFail($id);
            $this->quizId = $quiz->id;
            $this->type = $quiz->type;
            $this->title = $quiz->title;
            $this->description = $quiz->description;
            $this->duration_minutes = $quiz->duration_minutes;
            $this->passing_score = $quiz->passing_score;
        }

        $this->isOpen = true;
    }

    public function save(): void
    {
        $activeClassId = session('active_class_id');
        if (!$activeClassId) {
            $this->dispatch('toast-notification', ['type' => 'danger', 'message' => 'Pilih kelas aktif terlebih dahulu!']);
            return;
        }

        // Cek jika membuat Pre-Test / Post-Test baru tetapi sudah ada di kelas ini
        if (!$this->quizId && in_array($this->type, ['pretest', 'posttest'])) {
            $exists = Quiz::where('class_id', $activeClassId)
                ->where('type', $this->type)
                ->exists();

            if ($exists) {
                $typeName = $this->type === 'pretest' ? 'Pre-Test' : 'Post-Test';
                $this->addError('type', "Kelas ini sudah memiliki {$typeName}! Hanya diperbolehkan maksimal 1.");
                return;
            }
        }

        // Pastikan judul Pre-Test dan Post-Test tetap konsisten
        if ($this->type === 'pretest') {
            $this->title = 'Pre-Test';
        } elseif ($this->type === 'posttest') {
            $this->title = 'Post-Test';
        }

        $this->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:pretest,quiz,posttest',
            'description' => 'nullable|string',
            'duration_minutes' => 'required|integer|min:1',
            'passing_score' => 'required|integer|min:0|max:100',
        ]);

        $quiz = Quiz::updateOrCreate(
            ['id' => $this->quizId],
            [
                'class_id' => $activeClassId,
                'type' => $this->type,
                'title' => $this->title,
                'description' => $this->description,
                'duration_minutes' => $this->duration_minutes,
                'passing_score' => $this->passing_score,
                'is_active' => true,
            ]
        );

        if (!$this->quizId) {
            $lastOrder = LearningLayout::where('class_id', $activeClassId)->max('order_position') ?? 0;
            LearningLayout::create([
                'class_id' => $activeClassId,
                'learnable_type' => Quiz::class,
                'learnable_id' => $quiz->id,
                'order_position' => $lastOrder + 1,
            ]);
        }

        $this->isOpen = false;
        $this->dispatch('toast-notification', ['type' => 'success', 'message' => 'Evaluasi/Kuis berhasil disimpan!']);
        $this->dispatch('refresh-materi-page');

    }

    public function render()
    {
        return view('livewire.admin.components.materi.quiz-form-modal');
    }
}