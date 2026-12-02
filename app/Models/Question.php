<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_id',
        'type',
        'question_text',
        'correct_answer',
        'ai_evaluation_rubric',
        'points',
    ];

    protected $casts = [
        // 'options' => 'array', -> DIHAPUS karena kita menggunakan relasi tabel hasMany(Option::class)
        'points' => 'integer',
    ];

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function options()
    {
        return $this->hasMany(Option::class, 'question_id', 'id');
    }

    public function attemptAnswers(): HasMany
    {
        return $this->hasMany(QuizAttemptAnswer::class);
    }

    public function isEssay(): bool
    {
        return $this->type === 'essay';
    }

    public function isMultipleChoice(): bool
    {
        return $this->type === 'multiple_choice';
    }

    public function toAiPayload(string $studentAnswer): array
    {
        return [
            'question_id' => $this->id,
            'question_text' => $this->question_text,
            'reference_answer' => $this->correct_answer,
            'ai_evaluation_rubric' => $this->ai_evaluation_rubric,
            'student_answer' => $studentAnswer,
            'points' => $this->points,
        ];
    }
}