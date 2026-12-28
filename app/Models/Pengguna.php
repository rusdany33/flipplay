<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Pengguna extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    public const ROLE_USER = 'user';
    public const ROLE_CREATOR = 'creator';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Media yang dikoleksi pengguna (many-to-many, dari Modul 4).
     */
    public function media()
    {
        return $this->belongsToMany(Media::class, 'media_pengguna')->withTimestamps();
    }

    /**
     * Konten yang dibuat pengguna lewat Creator Studio.
     */
    public function contents()
    {
        return $this->hasMany(Media::class, 'creator_id');
    }

    /**
     * Rating yang diberikan pengguna.
     */
    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    // ===== JWTSubject =====

    /**
     * Identitas yang disimpan di klaim "sub" pada payload JWT.
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Klaim tambahan yang ikut disimpan di payload JWT.
     */
    public function getJWTCustomClaims(): array
    {
        return [
            'nama' => $this->nama,
            'role' => $this->role,
        ];
    }
}
