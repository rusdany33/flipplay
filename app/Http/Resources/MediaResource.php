<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'judul' => $this->judul,
            'jenis' => $this->jenis,
            'genre' => $this->genre,
            'deskripsi' => $this->deskripsi,
            'tahun_rilis' => $this->tahun_rilis,
            'poster_path' => $this->poster_path,
            'poster_url' => $this->poster_url,
            'creator' => $this->whenLoaded('creator', fn () => $this->creator ? [
                'id' => $this->creator->id,
                'nama' => $this->creator->nama,
            ] : null),
            'created_at' => $this->created_at ? $this->created_at->format('Y-m-d H:i:s') : null,
            'updated_at' => $this->updated_at ? $this->updated_at->format('Y-m-d H:i:s') : null,
            'pengguna' => $this->whenLoaded('pengguna', function () {
                return PenggunaResource::collection($this->pengguna);
            }),
        ];
    }
}
