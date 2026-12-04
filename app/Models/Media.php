<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    use HasFactory;

    protected $table = 'medias';

    protected $fillable = [
        'creator_id',
        'judul',
        'jenis',
        'genre',
        'deskripsi',
        'tahun_rilis',
        'poster_path',
    ];

    protected $casts = [
        'tahun_rilis' => 'integer',
    ];

    public function pengguna()
    {
        return $this->belongsToMany(Pengguna::class, 'media_pengguna')->withTimestamps();
    }

    public function creator()
    {
        return $this->belongsTo(Pengguna::class, 'creator_id');
    }

    /**
     * URL publik poster (lewat symlink public/storage -> storage/app/public).
     */
    public function getPosterUrlAttribute(): ?string
    {
        return $this->poster_path ? Storage::disk('public')->url($this->poster_path) : null;
    }
}
