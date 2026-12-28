# FlipPlay

FlipPlay adalah katalog film, series, anime, dan dokumentasi. Pengunjung bisa melihat katalog, pengguna yang login bisa menyimpan konten ke koleksi, dan creator bisa mengelola kontennya sendiri lewat Creator Studio, termasuk mengunggah poster.

Repository ini berisi backend (REST API Laravel) dan frontend (HTML, CSS, dan JavaScript murni di folder `frontend/`).

## Teknologi

- Backend: Laravel 13, PHP 8.3, MySQL 8
- Autentikasi: JWT (`tymon/jwt-auth`)
- Frontend: HTML, CSS, JavaScript tanpa framework
- Pengujian API: Postman

## Instalasi

Yang dibutuhkan: PHP 8.3 atau lebih baru (ekstensi `pdo_mysql`, `openssl`, `fileinfo`, `mbstring`), Composer, dan MySQL.

1. Clone repository, lalu masuk ke foldernya.

   ```bash
   git clone https://github.com/rusdany33/flipplay.git
   cd flipplay
   ```

2. Pasang dependency.

   ```bash
   composer install
   ```

3. Salin `.env.example` menjadi `.env`, lalu sesuaikan `DB_USERNAME` dan `DB_PASSWORD`.

   ```bash
   cp .env.example .env
   ```

4. Buat database kosong bernama `flipplay` di MySQL.

5. Buat kunci aplikasi dan kunci JWT.

   ```bash
   php artisan key:generate
   php artisan jwt:secret --force
   ```

6. Buat tabel beserta data contoh, lalu hubungkan folder penyimpanan file.

   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

## Menjalankan

Backend dan frontend dijalankan di dua terminal terpisah, keduanya dari folder `flipplay`.

Backend, di http://127.0.0.1:8000:

```bash
php artisan serve
```

Frontend, di http://127.0.0.1:5500:

```bash
php -S 127.0.0.1:5500 -t frontend
```

Buka http://127.0.0.1:5500 di browser. Frontend juga bisa dijalankan dengan Live Server di VS Code. Buka folder `frontend` sebagai root, supaya Live Server tidak memuat ulang halaman setiap kali ada poster baru tersimpan.

Untuk mengembalikan data ke kondisi awal (semua data lama terhapus):

```bash
php artisan migrate:fresh --seed
```

## Akun demo

| Role | Email | Password |
|---|---|---|
| creator | andi@example.com | password123 |
| user | budi@example.com | password456 |

Akun yang dibuat lewat halaman Daftar selalu mendapat role `user`.

## Fitur dan cara menggunakannya

| Fitur | Siapa yang bisa | Cara menggunakan |
|---|---|---|
| Katalog konten | Semua pengunjung | Buka halaman utama. Konten terbaru tampil paling atas. Ketik judul lalu klik **Cari**, atau pilih jenis (Film, Series, Anime, Dokumentasi, Lainnya) untuk menyaring. |
| Daftar akun | Pengunjung | Klik **Daftar**, isi nama, email, dan password minimal 8 karakter. Akun baru selalu berperan `user`. |
| Login dan logout | Pengguna terdaftar | Klik **Login**, isi email dan password. Token JWT disimpan di browser dan dilampirkan otomatis pada tiap request. Klik **Keluar** untuk logout, dan token langsung tidak berlaku lagi di server. |
| Simpan ke koleksi | `user` dan `creator` yang sudah login | Klik **Simpan ke koleksi** pada sebuah konten. Tombolnya berubah menjadi **Tersimpan**, dan klik lagi untuk menghapusnya dari koleksi. |
| Rating media (challenge UAP) | `user` dan `creator` yang sudah login | Pilih nilai 1 sampai 5 pada **Rating kamu** di kartu konten, dan nilainya langsung tersimpan. Pilih nilai lain untuk mengubah, atau klik **Hapus**. Centang **Sudah saya rating** untuk melihat hanya konten yang pernah diberi rating. |
| Creator Studio | Hanya `creator` | Klik **Creator Studio**. Isi form untuk menambah konten, klik **Ubah** pada daftar untuk mengedit, dan **Hapus** untuk menghapus (ada dialog konfirmasi). Creator hanya bisa mengelola konten miliknya sendiri. |
| Unggah poster | Hanya `creator` | Pada form Creator Studio, pilih gambar di kolom **Poster** (JPG, PNG, atau WEBP, maksimal 2 MB). Setelah disimpan, klik **Buka file poster** untuk membuka gambar lewat URL publiknya. |

Hal lain yang perlu diketahui:

- Pengguna dengan role `user` tidak melihat menu Creator Studio. Jika membuka alamatnya langsung, ia dialihkan ke halaman Login dengan pesan penjelasan.
- Pengguna yang sudah login tidak bisa membuka halaman Login dan Daftar. Ia dialihkan ke katalog.
- Login dibatasi 5 percobaan per menit untuk satu email dan IP, supaya password tidak bisa ditebak berulang kali. Percobaan berikutnya dijawab 429 sampai waktunya lewat.
- Detail konten tidak menampilkan identitas pengguna yang menyimpannya, hanya jumlahnya (`total_tersimpan`).
- Jika token kedaluwarsa atau tidak valid, pengguna dikembalikan ke halaman Login dengan pesan sesi berakhir.
- Setiap proses kirim atau ambil data menampilkan keadaan memuat, dan tombolnya dinonaktifkan selama request berjalan. Kesalahan validasi tampil di bawah field yang bersangkutan.

## Fitur baru UAP: Media Rating Management

Pengguna yang sudah login bisa memberi, melihat, mengubah, dan menghapus rating miliknya pada setiap konten di katalog.

- Nilai rating berupa bilangan bulat: 1 (Sangat buruk), 2 (Buruk), 3 (Cukup), 4 (Baik), 5 (Sangat baik). Nilai lain ditolak dengan status 422.
- Satu pengguna hanya punya satu rating untuk satu konten. Penambahan kedua ditolak dengan status 409.
- Identitas pengguna diambil dari token JWT, jadi rating milik orang lain tidak bisa dilihat, diubah, atau dihapus.
- Data disimpan di tabel `ratings`, yang berelasi ke tabel `penggunas` dan `medias`.
- Pengujiannya ada di folder **6. Challenge UAP: Rating media** pada Postman Collection.

Bagian yang belum selesai: tidak ada. Rata-rata, statistik, dan peringkat rating memang tidak dibuat karena tidak diminta pada soal.

## Konfigurasi

| Pengaturan | Lokasi | Kegunaan |
|---|---|---|
| `LOCAL_API_URL`, `PRODUCTION_API_URL` | `frontend/js/config.js` | Alamat API untuk lokal dan production, dipilih otomatis dari alamat halaman |
| `CORS_ALLOWED_ORIGINS` | `.env` | Alamat frontend yang boleh memanggil API, dipisahkan koma |
| `APP_URL` | `.env` | Alamat backend, dipakai untuk menyusun URL poster |
| `JWT_TTL` | `.env` | Masa berlaku token dalam menit |

Jalankan `php artisan config:clear` jika perubahan `.env` belum terbaca.

## Struktur folder

```
flipplay/
├── app/
│   ├── Http/Controllers/    AuthController, MediaController, Studio/ContentController
│   ├── Http/Middleware/     RoleMiddleware (pembatasan role)
│   ├── Http/Requests/       aturan validasi
│   ├── Http/Resources/      bentuk respons JSON
│   └── Models/              Pengguna, Media
├── config/                  auth.php, jwt.php, cors.php
├── database/                migration dan seeder
├── docs/                    dokumentasi API dan deployment
├── frontend/
│   ├── index.html           katalog
│   ├── login.html
│   ├── register.html
│   ├── studio.html          Creator Studio
│   ├── css/style.css
│   ├── img/favicon.svg
│   └── js/
│       ├── config.js        alamat API
│       ├── api.js           request, apiFetch, penanganan 401
│       ├── auth.js          sesi, menu sesuai role, route guard, logout
│       ├── ui.js            pesan, loading, error per field
│       └── home.js, login.js, register.js, studio.js
├── postman/                 Postman Collection dan berkas uji upload
├── public/contoh-poster/    poster konten contoh, sumber foto di docs/KREDIT-POSTER.md
└── routes/api.php           daftar endpoint
```

## Dokumentasi API

Daftar endpoint ada di [docs/API.md](docs/API.md). Untuk mencobanya, import `postman/FlipPlay-Modul5.postman_collection.json` ke Postman, lalu jalankan foldernya berurutan. Token tersimpan otomatis setelah request Login.

- Collection bisa dijalankan berulang kali tanpa mereset database, karena email dan judul uji dibuat baru setiap kali.
- Request yang mengunggah file memakai berkas di `postman/berkas-uji`. Jika Postman tidak menemukannya, pilih ulang filenya di tab **Body** (kolom `poster`), atau atur **Working directory** Postman ke folder `postman`.
- Backend harus sedang berjalan di `http://127.0.0.1:8000`, dengan data awal dari `php artisan migrate --seed`.

## Deployment

- Frontend (Vercel): https://flipplay-two.vercel.app
- Backend (Railway): https://flipplay-production.up.railway.app/api/v1/medias

Langkah deployment ada di [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md).

## Jika ada masalah

| Gejala | Penyebab yang perlu dicek |
|---|---|
| "Tidak bisa terhubung ke server" | Backend belum berjalan, atau alamat frontend belum ada di `CORS_ALLOWED_ORIGINS` |
| `could not find driver` | Ekstensi `pdo_mysql` belum aktif di PHP yang dipakai |
| Poster tidak tampil | `php artisan storage:link` belum dijalankan, atau `APP_URL` tidak sama dengan alamat backend |
