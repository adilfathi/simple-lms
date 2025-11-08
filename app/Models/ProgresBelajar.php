<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgresBelajar extends Model
{
    protected $fillable = [
        'user_id',
        'materi_id',
        'kelas_id',
        'is_completed',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
    ];

    /**
     * Relasi ke User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Materi
     */
    public function materi(): BelongsTo
    {
        return $this->belongsTo(Materi::class);
    }

    /**
     * Relasi ke Kelas
     */
    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    /**
     * Tandai progres sebagai selesai
     */
    public function markAsCompleted(): void
    {
        $this->update(['is_completed' => true]);
    }

    /**
     * Tandai progres sebagai belum selesai
     */
    public function markAsIncomplete(): void
    {
        $this->update(['is_completed' => false]);
    }
}
