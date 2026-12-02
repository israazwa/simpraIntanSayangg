<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VrModule extends Model
{
    protected $table = 'vr_modules';

    protected $fillable = [
        'title',
        'description',
        'vr_url',
        'materi_url',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function steps(): HasMany
    {
        return $this->hasMany(VrModuleStep::class, 'vr_module_id')->orderBy('step_number', 'asc');
    }
}