# Deployment FlipPlay

| Bagian | Platform | Sumber |
|---|---|---|
| Backend (Laravel) | Railway | root repository |
| Database (MySQL) | Railway | layanan MySQL |
| Frontend | Vercel | folder `frontend/` |

Nama tombol di dashboard bisa sedikit berbeda dari yang tertulis di sini.

## 1. Backend di Railway

1. Buat project baru dari repository GitHub `flipplay`. Di **Settings > Source**, pilih branch yang berisi kode terbaru.
2. Di project yang sama, tambahkan **Database > MySQL**.
3. Di layanan `flipplay`, buka **Settings > Networking**, lalu **Generate Domain**.
4. Tambahkan volume pada layanan `flipplay` dengan mount path `/app/storage/app/public`. Tanpa volume, semua poster hilang setiap kali deploy ulang.
5. Di **Settings > Deploy**, isi **Pre-deploy Command**:

   ```
   php artisan migrate --force --seed
   ```

   Data contoh hanya dibuat sekali, jadi perintah ini aman dijalankan pada setiap deploy.

6. Di **Variables > Raw Editor**, isi:

   ```
   APP_NAME=FlipPlay
   APP_ENV=production
   APP_DEBUG=false
   APP_KEY=
   APP_URL=https://${{RAILWAY_PUBLIC_DOMAIN}}
   LOG_CHANNEL=stderr
   DB_CONNECTION=mysql
   DB_URL=${{MySQL.MYSQL_URL}}
   FILESYSTEM_DISK=public
   CACHE_STORE=database
   SESSION_DRIVER=database
   QUEUE_CONNECTION=database
   JWT_SECRET=
   JWT_TTL=60
   CORS_ALLOWED_ORIGINS=https://ALAMAT-FRONTEND.vercel.app
   ```

   Isi `APP_KEY` dan `JWT_SECRET` dengan hasil dua perintah ini, yang dijalankan di komputer sendiri. Jangan pakai kunci dari `.env` lokal, dan jangan simpan nilainya di repository.

   ```bash
   php artisan key:generate --show
   php artisan jwt:secret --show
   ```

7. Deploy, lalu buka `https://DOMAIN-RAILWAY/api/v1/medias`. Hasilnya harus JSON berisi daftar konten.

Railway menjalankan `storage:link` dan `optimize` sendiri saat aplikasi dimulai.

## 2. Frontend di Vercel

1. Di `frontend/js/config.js`, isi `PRODUCTION_API_URL` dengan `https://DOMAIN-RAILWAY/api`, lalu commit dan push.
2. Di Vercel, import repository `flipplay`.
3. Atur **Root Directory** ke `frontend` dan **Framework Preset** ke **Other**. Build command dibiarkan kosong.
4. Deploy, lalu catat alamat production-nya.
5. Jika branch yang dipakai bukan branch utama, ubah **Production Branch** di pengaturan project.

## 3. Menghubungkan keduanya

Di Railway, isi `CORS_ALLOWED_ORIGINS` dengan alamat production dari Vercel, lalu deploy ulang. Untuk beberapa alamat, pisahkan dengan koma. Alamat preview Vercel berbeda pada tiap deploy, jadi request dari sana akan ditolak.

## 4. Pengecekan

- Frontend terbuka dari HP dengan data seluler, dan katalog tampil.
- Login berhasil, dan creator bisa mengunggah poster.
- Poster tampil, dan alamatnya diawali `https://DOMAIN-RAILWAY/storage/posters/`.
- Poster tetap ada setelah backend di-deploy ulang.
- Di tab Network, `Access-Control-Allow-Origin` pada respons API sama dengan alamat frontend.

## Jika ada masalah

| Gejala | Yang perlu dicek |
|---|---|
| "Tidak bisa terhubung ke server" | `PRODUCTION_API_URL`, `CORS_ALLOWED_ORIGINS`, dan apakah backend berjalan |
| `could not find driver` | `DB_CONNECTION=mysql` harus ada sebelum build, karena Railway memasang ekstensi berdasarkan nilai ini |
| Poster lama hilang | Volume belum terpasang di `/app/storage/app/public` |
| Alamat poster salah | Nilai `APP_URL` |
| Request pertama lambat | Pada paket gratis, layanan tidur setelah beberapa menit tanpa aktivitas |
