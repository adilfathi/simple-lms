<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Cek apakah user adalah Admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Cek apakah user adalah Peserta
     */
    public function isPeserta(): bool
    {
        return $this->role === 'peserta';
    }

    /**
     * Relasi ke ProgresBelajar
     */
    public function progresBelajar(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ProgresBelajar::class);
    }

    /**
     * Relasi ke UserKelas (enrollment)
     */
    public function userKelas(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(UserKelas::class);
    }

    /**
     * Relasi ke Certificate
     */
    public function certificates(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    /**
     * Get active enrollment (kelas yang sedang diikuti)
     */
    public function activeEnrollment(): ?\App\Models\UserKelas
    {
        return $this->userKelas()
            ->whereIn('status', ['enrolled', 'in_progress'])
            ->with('kelas')
            ->latest('enrolled_at')
            ->first();
    }
}
