<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    protected static function booted(): void
    {
        static::deleting(function (User $user) {
            // 1. Lepaskan relasi user_id & dosen_id pada kelas Guest (berlaku untuk admin maupun dosen)
            Classes::where('class_code', 'GST-Guest')
                ->where('user_id', $user->id)
                ->update(['user_id' => null]);

            Classes::where('class_code', 'GST-Guest')
                ->where('dosen_id', $user->id)
                ->update(['dosen_id' => null]);

            // 2. Untuk kelas reguler (bukan GST-Guest)
            if (in_array($user->role, ['dosen', 'admin'], true)) {
                Classes::where('class_code', '!=', 'GST-Guest')
                    ->where('user_id', $user->id)
                    ->update(['user_id' => null]);

                Classes::where('class_code', '!=', 'GST-Guest')
                    ->where('dosen_id', $user->id)
                    ->get()
                    ->each
                    ->delete();
            }
        });
    }

    public function isProtectedSuperadmin(): bool
    {
        return $this->email === '111202315287@mhs.dinus.ac.id' || $this->role === 'superadmin';
    }
    protected $fillable = [
        'university_id',
        'name',
        'role',
        'nim',
        'nidn',
        'email',
        'avatar',
        'email_verified_at',
        'google_id',
        'password',
        'terms_accepted',
        'terms_accepted_at',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'terms_accepted' => 'boolean',
            'terms_accepted_at' => 'datetime',
        ];
    }

    public function hasAcceptedTerms(): bool
    {
        return (bool) $this->terms_accepted && $this->terms_accepted_at !== null;
    }

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function classes(): HasMany
    {
        return $this->hasMany(Classes::class, 'user_id');
    }
    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class, 'university_id');
    }

    // Kelas yang diajar oleh dosen ini
    public function taughtClasses(): HasMany
    {
        return $this->hasMany(Classes::class, 'dosen_id');
    }

    // Kelas yang diikuti oleh pengguna/mahasiswa ini
    public function enrolledClasses()
    {
        return $this->belongsToMany(Classes::class, 'class_user', 'user_id', 'class_id')
            ->withPivot(['joined_at', 'is_active'])
            ->withTimestamps();
    }

    public function materialProgresses(): HasMany
    {
        return $this->hasMany(MaterialProgress::class);
    }

    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }
}