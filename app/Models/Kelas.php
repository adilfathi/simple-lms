<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Kelas extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($kelas) {
            if (empty($kelas->slug)) {
                $kelas->slug = Str::slug($kelas->name);
            }
        });

        static::updating(function ($kelas) {
            if ($kelas->isDirty('name') && empty($kelas->slug)) {
                $kelas->slug = Str::slug($kelas->name);
            }
        });
    }

    /**
     * Relasi many-to-many ke Materi
     */
    public function materis(): BelongsToMany
    {
        return $this->belongsToMany(Materi::class, 'kelas_materi')
            ->withPivot('order')
            ->orderBy('kelas_materi.order');
    }

    /**
     * Relasi ke UserKelas (enrollment)
     */
    public function userKelas(): HasMany
    {
        return $this->hasMany(UserKelas::class);
    }

    /**
     * Relasi ke Certificate
     */
    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    /**
     * Scope untuk kelas aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get route key name
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
