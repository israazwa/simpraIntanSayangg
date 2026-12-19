<?php

namespace App\Livewire\Siswa;

use App\Models\Quiz;
use App\Models\Question;
use App\Models\QuizAttempt;
use App\Models\QuizAttemptAnswer;
use App\Services\AiEssayGradingService;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.quiz')]
class KerjakanQuiz extends Component
{
    public Quiz $quiz;
    public ?QuizAttempt $attempt = null;

    public $questions;
    public int $currentIndex = 0;

    public array $answers = [];
    public array $doubtful = [];

    public int $warningCount = 0;
    public int $maxWarnings = 1;

    public int $remainingSeconds = 0;

    protected $listeners = [
        'save-answer' => 'saveAnswer',
        'go-to-question' => 'goToQuestion'
    ];

    public function mount(Quiz $quiz)
    {
        $this->quiz = $quiz;
        $user = Auth::user();

        $lastFailedAttempt = QuizAttempt::where('quiz_id', $this->quiz->id)
            ->where('user_id', $user->id)
            ->where('is_passed', false)
            ->where('grading_status', 'graded')
            ->whereNotNull('completed_at')
            ->latest('completed_at')
            ->first();

        if ($lastFailedAttempt) {
            $secondsSinceCompletion = $lastFailedAttempt->completed_at->diffInSeconds(now());
            if ($secondsSinceCompletion < 120) {
                session()->flash('error', 'Harap tunggu masa cooldown selesai.');
                return redirect()->route('siswa.materi');
            }
        }

        $this->attempt = QuizAttempt::where('quiz_id', $this->quiz->id)
            ->where('user_id', $user->id)
            ->whereNull('completed_at')
            ->first();

        if (!$this->attempt) {
            $this->attempt = QuizAttempt::create([
                'quiz_id' => $this->quiz->id,
                'user_id' => $user->id,
                'score' => 0,
                'user_answers' => [],
                'is_passed' => false,
                'grading_status' => 'graded',
            ]);
        }

        if ($this->attempt->completed_at) {
            return redirect()->route('siswa.materi');
        }

        // Ambil semua soal beserta relasi options secara eksplisit sekali di mount
        $allQuestions = Question::with('options')
            ->where('quiz_id', $this->quiz->id)
            ->get();

        // Cek apakah attempt ini sudah memiliki urutan soal acak yang tersimpan
        $savedArrayAnswers = $this->attempt->user_answers ?? [];
        $questionOrder = $savedArrayAnswers['question_order'] ?? null;

        if (!empty($questionOrder) && is_array($questionOrder)) {
            // Jika halaman di-refresh, pertahankan urutan soal sesuai sesi attempt ini
            $this->questions = $allQuestions
                ->sortBy(function ($q) use ($questionOrder) {
                    $pos = array_search($q->id, $questionOrder);
                    return $pos === false ? PHP_INT_MAX : $pos;
                })
                ->values();
        } else {
            // Jika attempt baru, acak urutan soal dan simpan ID-nya ke user_answers
            $this->questions = $allQuestions->shuffle()->values();

            $savedArrayAnswers['question_order'] = $this->questions->pluck('id')->toArray();
            $this->attempt->update([
                'user_answers' => $savedArrayAnswers,
            ]);
        }

        $totalAllowedSeconds = (int) $this->quiz->duration_minutes * 60;
        $elapsedSeconds = $this->attempt->created_at->diffInSeconds(now());
        $this->remainingSeconds = max(0, $totalAllowedSeconds - $elapsedSeconds);

        if ($this->remainingSeconds <= 0) {
            $this->submitQuiz('Waktu pengerjaan telah habis.');
            return;
        }

        $existingAnswers = QuizAttemptAnswer::where('quiz_attempt_id', $this->attempt->id)->get();
        foreach ($existingAnswers as $ans) {
            $this->answers[$ans->question_id] = $ans->answer_text;
        }

        if (isset($savedArrayAnswers['doubtful'])) {
            $this->doubtful = $savedArrayAnswers['doubtful'];
            $this->dispatch('sync-navigation');
        }
    }

    public function goToQuestion(int $index)
    {
        if (isset($this->questions[$index])) {
            $this->currentIndex = $index;
            $this->dispatch('sync-navigation');
        }
    }

    public function nextQuestion()
    {
        if ($this->currentIndex < count($this->questions) - 1) {
            $this->currentIndex++;
            $this->dispatch('sync-navigation');
        }
    }

    public function previousQuestion()
    {
        if ($this->currentIndex > 0) {
            $this->currentIndex--;
            $this->dispatch('sync-navigation');
        }
    }

    public function saveAnswer($questionId, $value)
    {
        $question = Question::find($questionId);
        if (!$question) {
            return;
        }

        $this->answers[$questionId] = (string) $value;

        QuizAttemptAnswer::updateOrCreate(
            [
                'quiz_attempt_id' => $this->attempt->id,
                'question_id' => $questionId,
            ],
            [
                'answer_text' => (string) $value,
            ]
        );

        $currentUserAnswers = $this->attempt->user_answers ?? [];
        $currentUserAnswers['responses'][$questionId] = (string) $value;
        $currentUserAnswers['doubtful'] = $this->doubtful;

        $this->attempt->update([
            'user_answers' => $currentUserAnswers,
        ]);
        $this->dispatch('sync-navigation');
    }

    public function toggleDoubtful($questionId)
    {
        $this->doubtful[$questionId] = !($this->doubtful[$questionId] ?? false);

        $currentUserAnswers = $this->attempt->user_answers ?? [];
        $currentUserAnswers['doubtful'] = $this->doubtful;

        $this->attempt->update([
            'user_answers' => $currentUserAnswers,
        ]);
        $this->dispatch('sync-navigation');
    }

    public function submitQuiz(?string $reason = null)
    {
        if ($this->attempt->completed_at) {
            return;
        }

        $aiGradingService = app(AiEssayGradingService::class);

        $earnedPoints = 0;
        $maxTotalPoints = 0;
        $hasPendingEssay = false;
        $pendingEssayCount = 0;

        foreach ($this->questions as $question) {
            $questionPoints = (int) ($question->points ?? 10);
            $maxTotalPoints += $questionPoints;
            $userAns = $this->answers[$question->id] ?? null;

            if ($question->type === 'multiple_choice') {
                $options = $question->options ?? collect();
                $correctOption = $options->where('is_correct', true)->first();

                $isCorrect = $userAns && $correctOption && (int) $userAns === (int) $correctOption->id;
                $scoreGiven = $isCorrect ? $questionPoints : 0;
                $earnedPoints += $scoreGiven;

                QuizAttemptAnswer::updateOrCreate(
                    [
                        'quiz_attempt_id' => $this->attempt->id,
                        'question_id' => $question->id,
                    ],
                    [
                        'answer_text' => $userAns,
                        'score_given' => $scoreGiven,
                        'feedback' => $isCorrect ? 'Jawaban pilihan ganda benar.' : 'Jawaban pilihan ganda belum tepat.',
                        'grading_status' => 'graded',
                    ]
                );
            } elseif ($question->type === 'essay') {
                $evaluation = $aiGradingService->evaluate($question, $userAns);

                if ($evaluation['status'] === 'pending') {
                    $hasPendingEssay = true;
                    $pendingEssayCount++;

                    QuizAttemptAnswer::updateOrCreate(
                        [
                            'quiz_attempt_id' => $this->attempt->id,
                            'question_id' => $question->id,
                        ],
                        [
                            'answer_text' => $userAns,
                            'score_given' => null,
                            'feedback' => $evaluation['feedback'],
                            'grading_status' => 'pending',
                        ]
                    );
                } else {
                    $scoreGiven = (int) $evaluation['score'];
                    $earnedPoints += $scoreGiven;

                    QuizAttemptAnswer::updateOrCreate(
                        [
                            'quiz_attempt_id' => $this->attempt->id,
                            'question_id' => $question->id,
                        ],
                        [
                            'answer_text' => $userAns,
                            'score_given' => $scoreGiven,
                            'feedback' => $evaluation['feedback'],
                            'grading_status' => 'graded',
                        ]
                    );
                }
            }
        }

        $finalScore = $maxTotalPoints > 0
            ? (int) round(($earnedPoints / $maxTotalPoints) * 100)
            : 0;

        $passingScore = $this->quiz->passing_score ?? 70;
        $isPassed = !$hasPendingEssay && ($finalScore >= $passingScore);
        $attemptStatus = $hasPendingEssay ? 'pending' : 'graded';

        $this->attempt->update([
            'score' => $finalScore,
            'is_passed' => $isPassed,
            'grading_status' => $attemptStatus,
            'completed_at' => now(),
        ]);

        if ($hasPendingEssay) {
            $prefix = $reason ? "{$reason} " : '';
            session()->flash(
                'warning',
                "{$prefix}Ujian berhasil dikumpulkan, namun {$pendingEssayCount} soal esai berstatus PENDING karena koneksi ke layanan penilai AI sedang terputus. Jawaban Anda telah tersimpan aman dan nilai akhir akan diperbarui setelah penilaian selesai."
            );
        } else {
            $statusLabel = $isPassed ? 'Lulus' : 'Belum Lulus';
            $prefix = $reason ? "{$reason} " : 'Lembar ujian berhasil dikumpulkan. ';
            session()->flash(
                'success',
                "{$prefix}Skor akhir Anda: {$finalScore}/100 ({$statusLabel})."
            );
        }

        return redirect()->route('siswa.materi');
    }

    public function render()
    {
        return view('livewire.siswa.kerjakan-quiz', [
            'currentQuestion' => $this->questions[$this->currentIndex] ?? null,
            'totalQuestions' => count($this->questions ?? []),
        ]);
    }
}