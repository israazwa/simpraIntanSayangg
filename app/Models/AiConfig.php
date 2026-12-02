<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class AiConfig extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'provider',
        'model_name',
        'api_endpoint',
        'api_key',
        'parameters',
        'status',
    ];

    protected $casts = [
        'parameters' => 'array', // Mengubah JSON ke array secara otomatis
    ];

    /**
     * Encrypt API Key saat disimpan ke database
     */
    public function setApiKeyAttribute($value)
    {
        $this->attributes['api_key'] = $value ? Crypt::encryptString($value) : null;
    }

    /**
     * Decrypt API Key saat dipanggil
     */
    public function getApiKeyAttribute($value)
    {
        return $value ? Crypt::decryptString($value) : null;
    }

    /**
     * Boot Method untuk menjaga aturan "Hanya 1 yang Aktif"
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($aiConfig) {
            if ($aiConfig->status === 'active') {
                DB::transaction(function () use ($aiConfig) {
                    static::where('id', '!=', $aiConfig->id ?? 0)
                        ->update(['status' => 'standby']);
                });
            }
        });
    }

    /**
     * Helper Scope untuk mengambil konfigurasi AI yang sedang aktif
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}