<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    use HasFactory;

    protected $table = 'medias';

    // Poster contoh ikut di repository, di public/contoh-poster
    public const FOLDER_POSTER_CONTOH = 'contoh-poster/';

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

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    /**
     * URL publik poster. Poster unggahan dibaca lewat symlink
     * public/storage -> storage/app/public, poster contoh langsung dari public.
     */
    public function getPosterUrlAttribute(): ?string
    {
        if ($this->poster_path && str_starts_with($this->poster_path, self::FOLDER_POSTER_CONTOH)) {
            return rtrim(config('app.url'), '/').'/'.$this->poster_path;
        }

        return $this->poster_path ? Storage::disk('public')->url($this->poster_path) : null;
    }
}
