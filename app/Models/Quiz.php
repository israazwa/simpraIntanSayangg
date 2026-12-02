<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'class_id',
        'type',
        'title',
        'description',
        'duration_minutes',
        'passing_score',
        'order_index',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'duration_minutes' => 'integer',
        'passing_score' => 'integer',
        'order_index' => 'integer',
    ];

    public function class(): BelongsTo
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }
    public function progresses()
    {
        return $this->morphMany(MaterialProgress::class, 'learnable');
    }
    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }
}