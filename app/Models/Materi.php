<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Materi extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'content',
        'image',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    /**
     * Boot method untuk auto-generate slug
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($materi) {
            if (empty($materi->slug)) {
                $materi->slug = Str::slug($materi->title);
            }
        });

        static::updating(function ($materi) {
            if ($materi->isDirty('title') && empty($materi->slug)) {
                $materi->slug = Str::slug($materi->title);
            }
        });
    }

    /**
     * Relasi ke ProgresBelajar
     */
    public function progresBelajar(): HasMany
    {
        return $this->hasMany(ProgresBelajar::class);
    }

    /**
     * Relasi many-to-many ke Tag
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'materi_tag');
    }

    /**
     * Relasi many-to-many ke Kelas
     */
    public function kelas(): BelongsToMany
    {
        return $this->belongsToMany(Kelas::class, 'kelas_materi')
            ->withPivot('order')
            ->orderBy('kelas_materi.order');
    }

    /**
     * Scope untuk materi yang published
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    /**
     * Get route key name untuk route model binding
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
