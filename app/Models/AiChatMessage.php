<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiChatMessage extends Model
{
    protected $fillable = [
        'session_id',
        'user_id',
        'ai_config_id',
        'role',
        'content',
        'provider',
        'model_name',
        'topic_tag',
        'is_quick_prompt',
        'is_out_of_scope',
        'is_error',
        'response_time_ms',
    ];

    protected $casts = [
        'is_quick_prompt' => 'boolean',
        'is_out_of_scope' => 'boolean',
        'is_error' => 'boolean',
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(AiChatSession::class, 'session_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function aiConfig(): BelongsTo
    {
        return $this->belongsTo(AiConfig::class, 'ai_config_id');
    }
}