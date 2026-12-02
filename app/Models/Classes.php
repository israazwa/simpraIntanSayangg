<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Classes extends Model
{
    use HasFactory;
    protected static function booted(): void
    {
        static::deleting(function (Classes $class) {
            if ($class->isProtectedGuestClass()) {
                throw new \RuntimeException('Kelas Guest SIMPRA (GST-Guest) dilindungi sistem dan tidak dapat dihapus.');
            }
        });
    }

    public function isProtectedGuestClass(): bool
    {
        return $this->class_code === 'GST-Guest';
    }
    protected $table = 'classes';

    protected $fillable = [
        'university_id',
        'dosen_id',
        'user_id',
        'name',
        'description',
        'is_active',
        'class_code',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Relasi ke Perguruan Tinggi
     */
    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class, 'university_id');
    }

    /**
     * Relasi ke Dosen/Admin pemilik kelas
     */
    public function admin1()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function admin2()
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }

    public function getPengampuListAttribute()
    {
        return collect([$this->admin1, $this->admin2])->filter()->unique('id');
    }
    public function dosen(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'class_user', 'class_id', 'user_id')
            ->withPivot('joined_at', 'is_active')
            ->withTimestamps();
    }
    /**
     * Relasi ke Mahasiswa yang terdaftar di kelas ini
     */
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'class_user', 'class_id', 'user_id')
            ->withPivot('joined_at', 'is_active')
            ->withTimestamps();
    }

    /**
     * Alias relasi enrolledClasses (Menghindari error jika dipanggil via enrolledClasses)
     */
    public function enrolledClasses(): BelongsToMany
    {
        return $this->students();
    }

    /**
     * Relasi ke Materi Pembelajaran
     */
    public function materials(): HasMany
    {
        return $this->hasMany(Material::class, 'class_id');
    }

    /**
     * Relasi ke Kuis Kelas
     */
    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class, 'class_id');
    }
}