<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VrModuleStep extends Model
{
    protected $table = 'vr_module_steps';

    protected $fillable = [
        'vr_module_id',
        'step_number',
        'title',
        'markdown_content',
    ];

    protected $casts = [
        'step_number' => 'integer',
    ];

    public function module(): BelongsTo
    {
        return $this->belongsTo(VrModule::class, 'vr_module_id');
    }
}