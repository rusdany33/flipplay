<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\Pengguna;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->buatDataAwal();
        $this->call(KontenContohSeeder::class);
    }

    private function buatDataAwal(): void
    {
        // Saat deploy, seeder dijalankan setiap kali. Data contoh cukup dibuat sekali.
        if (Pengguna::where('email', 'andi@example.com')->exists()) {
            return;
        }

        // Seed Pengguna (role: creator & user)
        $pengguna1 = Pengguna::create([
            'nama' => 'Andi Subarjo',
            'email' => 'andi@example.com',
            'password' => 'password123',
            'role' => Pengguna::ROLE_CREATOR,
        ]);

        $pengguna2 = Pengguna::create([
            'nama' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => 'password456',
            'role' => Pengguna::ROLE_USER,
        ]);

        // Seed Media (dibuat oleh creator Andi)
        $media1 = Media::create([
            'creator_id' => $pengguna1->id,
            'judul' => 'Doraemon: Nobita dan Samudera Galaksi',
            'jenis' => 'anime',
            'genre' => 'fantasy,sci-fi',
            'deskripsi' => 'Film animasi klasik tentang Doraemon dan teman-temannya.',
            'tahun_rilis' => 1996,
        ]);

        $media2 = Media::create([
            'creator_id' => $pengguna1->id,
            'judul' => 'The Moon',
            'jenis' => 'film',
            'genre' => 'drama,romantis',
            'deskripsi' => 'Film Korea tentang cinta dan pengorbanan.',
            'tahun_rilis' => 2023,
        ]);

        $media3 = Media::create([
            'creator_id' => $pengguna1->id,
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
