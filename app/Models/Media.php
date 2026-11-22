<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    use HasFactory;

    protected $table = 'medias';

    protected $fillable = [
        'judul',
        'jenis',
        'genre',
        'deskripsi',
        'tahun_rilis',
    ];

    protected $casts = [
        'tahun_rilis' => 'integer',
    ];

    public function pengguna()
    {
        return $this->belongsToMany(Pengguna::class, 'media_pengguna')->withTimestamps();
    }
}
