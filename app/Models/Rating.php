<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    // Arti setiap nilai rating
    public const LABEL = [
        1 => 'Sangat buruk',
        2 => 'Buruk',
        3 => 'Cukup',
        4 => 'Baik',
        5 => 'Sangat baik',
    ];

    protected $fillable = [
        'media_id',
        'nilai',
    ];

    protected $casts = [
        'nilai' => 'integer',
    ];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class);
    }

    public function media()
    {
        return $this->belongsTo(Media::class);
    }
}
