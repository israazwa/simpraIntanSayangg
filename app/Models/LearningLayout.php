<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class LearningLayout extends Model
{
    use HasFactory;

    protected $fillable = [
        'class_id',
        'learnable_type',
        'learnable_id',
        'order_position',
    ];

    public function learnable(): MorphTo
    {
        return $this->morphTo();
    }

    public function class(): BelongsTo
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }
}