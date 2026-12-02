<?php

namespace App\Livewire\Admin\Components\Materi;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Option;

class QuestionBankModal extends Component
{
    public bool $isOpen = false;
    public ?Quiz $quiz = null;

    public ?int $editingQuestionId = null;
    public string $question_text = '';

    public string $type = 'essay';

    public bool $has_ai_reference = false;
    public ?string $correct_answer = null;
    public ?string $ai_evaluation_rubric = null;

    public bool $isDeleteConfirmOpen = false;
    public ?int $deletingQuestionId = null;

    public ?string $alertMessage = null;
    public string $alertType = 'success';

    public array $options = [];

    #[On('open-question-modal')]
    public function openModal(int $quizId): void
    {
        $this->resetValidation();
        $this->quiz = Quiz::with(['questions.options'])->findOrFail($quizId);

        $this->resetForm();
        $this->isOpen = true;
    }

    public function resetForm(): void
    {
        $this->resetValidation();
        $this->editingQuestionId = null;
        $this->question_text = '';
        $this->correct_answer = null;
        $this->ai_evaluation_rubric = null;
        $this->has_ai_reference = false;
        $this->alertMessage = null;
        $this->isDeleteConfirmOpen = false;
        $this->deletingQuestionId = null;
        $this->resetOptions();

        if ($this->quiz) {
            $firstQuestion = Question::where('quiz_id', $this->quiz->id)->first();
            if ($firstQuestion) {
                $this->type = $firstQuestion->type;
            } else {
                $this->type = $this->type ?: 'essay';
            }
        }
    }

    public function updatedType($value): void
    {
        if ($value === 'essay') {
            $this->options = [];
        } else if ($value === 'multiple_choice' && count($this->options) < 2) {
            $this->resetOptions();
            $this->has_ai_reference = false;
            $this->correct_answer = null;
            $this->ai_evaluation_rubric = null;
        }
    }

    public function updatedHasAiReference($value): void
    {
        if (!$value) {
            $this->correct_answer = null;
            $this->ai_evaluation_rubric = null;
        }
    }

    public function resetOptions(): void
    {
        $this->options = [
            ['text' => '', 'is_correct' => true],
            ['text' => '', 'is_correct' => false],
        ];
    }

    public function addOption(): void
    {
        if (count($this->options) < 6) {
            $this->options[] = ['text' => '', 'is_correct' => false];
        } else {
            $this->showAlert('Maksimal 6 opsi jawaban!', 'danger');
        }
    }

    public function removeOption(int $index): void
    {
        if (count($this->options) > 2) {
            $wasCorrect = $this->options[$index]['is_correct'];
            unset($this->options[$index]);
            $this->options = array_values($this->options);

            if ($wasCorrect && count($this->options) > 0) {
                $this->options[0]['is_correct'] = true;
            }
        }
    }

    public function setCorrectOption(int $selectedIndex): void
    {
        foreach ($this->options as $i => $opt) {
            $this->options[$i]['is_correct'] = ($i === $selectedIndex);
        }
    }

    public function editQuestion(int $questionId): void
    {
        $this->resetValidation();

        $question = Question::where('id', $questionId)->with('options')->firstOrFail();

        $this->editingQuestionId = $question->id;
        $this->question_text = (string) $question->question_text;
        $this->type = (string) $question->type;
        $this->correct_answer = $question->correct_answer;
        $this->ai_evaluation_rubric = $question->ai_evaluation_rubric;

        $this->has_ai_reference = !empty($question->correct_answer) || !empty($question->ai_evaluation_rubric);

        if ($this->type === 'multiple_choice') {
            $this->options = [];
            $dbOptions = Option::where('question_id', $question->id)->get();

            if ($dbOptions->isNotEmpty()) {
                foreach ($dbOptions as $opt) {
                    $this->options[] = [
                        'text' => (string) $opt->option_text,
                        'is_correct' => (bool) $opt->is_correct,
                    ];
                }
            } else {
                $this->resetOptions();
            }
        } else {
            $this->options = [];
        }

        $this->showAlert("Mode pengubahan soal aktif.", 'success');
    }

    public function saveQuestion(): void
    {
        if (!$this->quiz)
            return;

        $firstQuestion = Question::where('quiz_id', $this->quiz->id)
            ->when($this->editingQuestionId, fn($q) => $q->where('id', '!=', $this->editingQuestionId))
            ->first();

        if ($firstQuestion) {
            $this->type = $firstQuestion->type;
        }

        $rules = [
            'question_text' => 'required|string',
            'type' => 'required|in:multiple_choice,essay',
        ];

        if ($this->type === 'essay' && $this->has_ai_reference) {
            $rules['correct_answer'] = 'required|string';
            $rules['ai_evaluation_rubric'] = 'nullable|string';
        }

        if ($this->type === 'multiple_choice') {
            $rules['options'] = 'required|array|min:2|max:6';
            $rules['options.*.text'] = 'required|string';
        }

        $this->validate($rules, [
            'options.*.text.required' => 'Teks opsi jawaban tidak boleh kosong!',
            'correct_answer.required' => 'Kunci jawaban referensi AI wajib diisi jika mode referensi diaktifkan!'
        ]);

        $questionData = [
            'question_text' => $this->question_text,
            'type' => $this->type,
            'correct_answer' => $this->type === 'essay' && $this->has_ai_reference ? $this->correct_answer : null,
            'ai_evaluation_rubric' => $this->type === 'essay' && $this->has_ai_reference ? $this->ai_evaluation_rubric : null,
        ];

        if ($this->editingQuestionId) {
            $question = Question::findOrFail($this->editingQuestionId);
            $question->update($questionData);

            if ($this->type === 'multiple_choice') {
                Option::where('question_id', $question->id)->delete();
                foreach ($this->options as $opt) {
                    Option::create([
                        'question_id' => $question->id,
                        'option_text' => $opt['text'],
                        'is_correct' => $opt['is_correct'],
                    ]);
                }
            } else {
                Option::where('question_id', $question->id)->delete();
            }

            $message = 'Butir soal berhasil diperbarui!';
        } else {
            $questionData['quiz_id'] = $this->quiz->id;
            $question = Question::create($questionData);

            if ($this->type === 'multiple_choice') {
                foreach ($this->options as $opt) {
                    Option::create([
                        'question_id' => $question->id,
                        'option_text' => $opt['text'],
                        'is_correct' => $opt['is_correct'],
                    ]);
                }
            }

            $message = 'Butir soal baru berhasil ditambahkan!';
        }

        $this->resetForm();
        $this->quiz->load('questions.options');

        $this->showAlert($message, 'success');
        $this->dispatch('toast-notification', ['type' => 'success', 'message' => $message]);
    }

    public function confirmDelete(int $questionId): void
    {
        $this->deletingQuestionId = $questionId;
        $this->isDeleteConfirmOpen = true;
    }

    public function executeDelete(): void
    {
        if (!$this->deletingQuestionId)
            return;

        Question::where('id', $this->deletingQuestionId)->where('quiz_id', $this->quiz->id)->delete();

        if ($this->editingQuestionId === $this->deletingQuestionId) {
            $this->editingQuestionId = null;
        }

        $this->isDeleteConfirmOpen = false;
        $this->deletingQuestionId = null;

        $this->quiz->load('questions.options');
        $this->resetForm();

        $this->showAlert('Butir soal berhasil dihapus!', 'success');
        $this->dispatch('toast-notification', ['type' => 'success', 'message' => 'Soal berhasil dihapus!']);
    }

    public function showAlert(string $message, string $type = 'success'): void
    {
        $this->alertMessage = $message;
        $this->alertType = $type;
    }

    public function render()
    {
        return view('livewire.admin.components.materi.question-bank-modal');
    }
}