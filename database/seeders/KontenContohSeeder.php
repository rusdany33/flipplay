<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Melengkapi katalog dengan konten contoh, lima untuk tiap jenis. Posternya dibuat
 * dari foto berlisensi bebas, bukan poster resmi. Sumbernya: docs/KREDIT-POSTER.md.
 */
class KontenContohSeeder extends Seeder
{
    private const POSTER_KONTEN_AWAL = [
        'Doraemon: Nobita dan Samudera Galaksi' => 'doraemon.jpg',
        'The Moon' => 'the-moon.jpg',
        'Interstellar' => 'interstellar.jpg',
    ];

    // Judul, jenis, genre, tahun rilis, deskripsi, poster.
    private const KONTEN_BARU = [
        ['Pink Floyd: Live at Pompeii', 'lainnya', 'konser, musik', 1972, 'Pink Floyd tampil tanpa penonton di amfiteater kuno Pompeii.', 'pompeii.jpg'],
        ['Apollo 11', 'dokumentasi', 'sejarah, antariksa', 2019, 'Rekaman arsip misi pertama yang mendaratkan manusia di bulan.', 'apollo-11.jpg'],
        ['A Silent Voice', 'anime', 'drama', 2016, 'Seorang remaja berusaha menebus kesalahannya kepada teman tunarungu yang dulu ia rundung.', 'silent-voice.jpg'],
        ['Breaking Bad', 'series', 'drama, kriminal', 2008, 'Guru kimia yang mengidap kanker beralih menjadi pembuat narkoba.', 'breaking-bad.jpg'],
        ['Cats', 'lainnya', 'musikal', 1998, 'Rekaman panggung musikal Andrew Lloyd Webber tentang sekelompok kucing.', 'cats.jpg'],
        ['The Martian', 'film', 'sci-fi, petualangan', 2015, 'Astronaut yang tertinggal di Mars bertahan hidup sambil menunggu dijemput.', 'the-martian.jpg'],
        ['My Octopus Teacher', 'dokumentasi', 'alam', 2020, 'Persahabatan seorang pembuat film dengan gurita liar di Afrika Selatan.', 'octopus.jpg'],
        ['Stranger Things', 'series', 'sci-fi, horor', 2016, 'Hilangnya seorang anak membuka rahasia gelap di kota kecil Hawkins.', 'stranger-things.jpg'],
        ['The Phantom of the Opera at the Royal Albert Hall', 'lainnya', 'musikal', 2011, 'Pertunjukan ulang tahun ke-25 musikal ini di London.', 'phantom.jpg'],
        ['Weathering with You', 'anime', 'romantis, fantasi', 2019, 'Remaja yang kabur ke Tokyo bertemu gadis yang bisa menghentikan hujan.', 'weathering.jpg'],
        ['Planet Earth', 'dokumentasi', 'alam', 2006, 'Serial tentang alam liar dari kutub, gurun, gua, sampai laut dalam.', 'planet-earth.jpg'],
        ['Chernobyl', 'series', 'drama, sejarah', 2019, 'Ledakan reaktor nuklir tahun 1986 dan orang-orang yang menanggung akibatnya.', 'chernobyl.jpg'],
        ['Hamilton', 'lainnya', 'musikal, sejarah', 2020, 'Rekaman panggung musikal tentang Alexander Hamilton, salah satu pendiri Amerika Serikat.', 'hamilton.jpg'],
        ['March of the Penguins', 'dokumentasi', 'alam', 2005, 'Perjalanan penguin kaisar melintasi es Antarktika untuk berkembang biak.', 'penguins.jpg'],
        ['Laskar Pelangi', 'film', 'drama, keluarga', 2008, 'Sepuluh anak Belitung berjuang untuk tetap sekolah bersama guru mereka.', 'laskar-pelangi.jpg'],
        ["The Queen's Gambit", 'series', 'drama', 2020, 'Seorang anak yatim piatu tumbuh menjadi pecatur hebat sambil melawan kecanduan.', 'queens-gambit.jpg'],
        ['Your Name', 'anime', 'romantis, fantasi', 2016, 'Dua remaja yang tidak saling kenal tiba-tiba bertukar tubuh.', 'your-name.jpg'],
        ['Stop Making Sense', 'lainnya', 'konser, musik', 1984, 'Film konser Talking Heads, terkenal dengan jas kebesaran David Byrne.', 'stop-making-sense.jpg'],
        ['Parasite', 'film', 'thriller, komedi gelap', 2019, 'Satu keluarga miskin masuk ke rumah keluarga kaya lewat serangkaian tipu daya.', 'parasite.jpg'],
        ['Free Solo', 'dokumentasi', 'olahraga, petualangan', 2018, 'Alex Honnold memanjat tebing El Capitan tanpa tali pengaman.', 'free-solo.jpg'],
        ['Gadis Kretek', 'series', 'drama, romantis', 2023, 'Kisah cinta dan rahasia keluarga di tengah industri kretek Indonesia.', 'gadis-kretek.jpg'],
        ['Spirited Away', 'anime', 'fantasi, petualangan', 2001, 'Chihiro terjebak di dunia roh dan bekerja di pemandian untuk menyelamatkan orang tuanya.', 'spirited-away.jpg'],
    ];

    public function run(): void
    {
        // Cukup sekali. Setelah itu, konten contoh yang diubah atau dihapus
        // creator tidak dikembalikan lagi pada deploy berikutnya.
        if (Media::whereIn('judul', array_column(self::KONTEN_BARU, 0))->exists()) {
            return;
        }

        $creator = Pengguna::where('email', 'andi@example.com')->firstOrFail();

        DB::transaction(function () use ($creator) {
            foreach (self::POSTER_KONTEN_AWAL as $judul => $poster) {
                Media::where('judul', $judul)
                    ->whereNull('poster_path')
                    ->update(['poster_path' => Media::FOLDER_POSTER_CONTOH.$poster]);
            }

            foreach (self::KONTEN_BARU as [$judul, $jenis, $genre, $tahun, $deskripsi, $poster]) {
                Media::create([
                    'creator_id' => $creator->id,
                    'judul' => $judul,
                    'jenis' => $jenis,
                    'genre' => $genre,
                    'deskripsi' => $deskripsi,
                    'tahun_rilis' => $tahun,
                    'poster_path' => Media::FOLDER_POSTER_CONTOH.$poster,
                ]);
            }
        });
    }
}
