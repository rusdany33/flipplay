<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\Pengguna;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed Pengguna
        $pengguna1 = Pengguna::create([
            'nama' => 'Andi Subarjo',
            'email' => 'andi@example.com',
            'password' => bcrypt('password123'),
        ]);

        $pengguna2 = Pengguna::create([
            'nama' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => bcrypt('password456'),
        ]);

        // Seed Media
        $media1 = Media::create([
            'judul' => 'Doraemon: Nobita dan Samudera Galaksi',
            'jenis' => 'anime',
            'genre' => 'fantasy,sci-fi',
            'deskripsi' => 'Film animasi klasik tentang Doraemon dan teman-temannya.',
            'tahun_rilis' => 1996,
        ]);

        $media2 = Media::create([
            'judul' => 'The Moon',
            'jenis' => 'film',
            'genre' => 'drama,romantis',
            'deskripsi' => 'Film Korea tentang cinta dan pengorbanan.',
            'tahun_rilis' => 2023,
        ]);

        $media3 = Media::create([
            'judul' => 'Interstellar',
            'jenis' => 'film',
            'genre' => 'sci-fi,avengers',
            'deskripsi' => 'Film sci-fi tentang perjalanan ke luar angkasa.',
            'tahun_rilis' => 2014,
        ]);

        // Relasi koleksi
        $media1->pengguna()->attach($pengguna1->id);
        $media2->pengguna()->attach($pengguna2->id);
        $media3->pengguna()->attach($pengguna1->id);
        $media3->pengguna()->attach($pengguna2->id);
    }
}
