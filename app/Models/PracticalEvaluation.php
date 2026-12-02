<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PracticalEvaluation extends Model
{
    use HasFactory;

    protected $table = 'practical_evaluations';

    protected $fillable = [
        'user_id',
        'dosen_id',
        'class_id',
        'university_id',
        'title',
        'description',
        'evaluated_at',
        'score',
        'is_passed',
        'strengths',
        'weaknesses',
        'feedback',
    ];

    protected $casts = [
        'evaluated_at' => 'datetime',
        'is_passed' => 'boolean',
        'score' => 'integer',
    ];

    /**
     * Relasi ke Mahasiswa yang dinilai
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke Dosen Penilai
     */
    public function dosen(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }

    /**
     * Relasi ke Kelas
     */
    public function class(): BelongsTo
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }

    /**
     * Relasi ke Perguruan Tinggi
     */
    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class, 'university_id');
    }
}