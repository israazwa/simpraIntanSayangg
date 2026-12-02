<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class University extends Model
{
    use HasFactory;
    protected static function booted(): void
    {
        static::deleting(function (University $university) {
            if ($university->isProtectedDefault()) {
                throw new \RuntimeException('Universitas default sistem (UDINUS) tidak dapat dihapus.');
            }
        });
    }

    public function isProtectedDefault(): bool
    {
        return $this->code === 'UDINUS';
    }
    protected $fillable = [
        'name',
        'code',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function classes(): HasMany
    {
        return $this->hasMany(Classes::class);
    }
}