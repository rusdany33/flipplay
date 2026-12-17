# FlipPlay API — Modul 5 (JWT, Middleware, Role, Creator Studio, File Upload)

Lanjutan API FlipPlay Modul 4. Yang ditambahkan:

| Fitur | Implementasi |
|---|---|
| Autentikasi JWT | `tymon/jwt-auth`, guard `api` (driver `jwt`) di `config/auth.php`, model `Pengguna` implements `JWTSubject` |
| 4 endpoint wajib | `POST /api/auth/register`, `POST /api/auth/login`, `POST /api/auth/logout`, `GET /api/me` (+ bonus `POST /api/auth/refresh`) |
| Middleware authentication | `auth:api` (bawaan Laravel + guard JWT) |
| Middleware authorization | `app/Http/Middleware/RoleMiddleware.php`, alias `role` → `role:creator` |
| 2 role | `user` (penonton) dan `creator` (kolom `role` di tabel `penggunas`) |
| Creator Studio | `app/Http/Controllers/Studio/ContentController.php` — CRUD konten milik creator sendiri |
| File upload | field `poster` pada konten, disimpan ke disk `public` (`storage/app/public/posters`) |
| Validasi file | `image`, `mimes:jpg,jpeg,png,webp`, `max:2048` (2 MB) |
| URL publik | `php artisan storage:link` → `http://127.0.0.1:8000/storage/posters/xxx.png` (field `poster_url`) |
| CORS | `config/cors.php`, origin diatur lewat `CORS_ALLOWED_ORIGINS` di `.env` |

## Menjalankan (Laragon)

Pakai PHP milik Laragon (punya `pdo_mysql`, `openssl`, `fileinfo`). PHP 8.5 dari winget di PATH **tidak** punya ekstensi itu. Jalankan dari Terminal Laragon (Cmder), atau panggil `C:\laragon\bin\php\php-8.3.37-Win32-vs16-x64\php.exe` langsung.

```bash
# MySQL Laragon harus jalan (Start All). Database: flipplay, user root tanpa password (lihat .env)
php artisan migrate:fresh --seed   # reset data + akun contoh
php artisan storage:link           # sekali saja (sudah dibuat)
php artisan serve                  # http://127.0.0.1:8000
```

Akun hasil seeder:

| Email | Password | Role |
|---|---|---|
| andi@example.com | password123 | creator |
| budi@example.com | password456 | user |

## Daftar endpoint

| Method | URL | Akses | Keterangan |
|---|---|---|---|
| POST | /api/auth/register | public | body: nama, email, password, password_confirmation, role (opsional: user/creator) |
| POST | /api/auth/login | public | balikan `access_token` |
| GET | /api/me | auth | profil dari token |
| POST | /api/auth/logout | auth | token di-blacklist |
| POST | /api/auth/refresh | auth | token baru, token lama tidak berlaku |
| GET | /api/v1/medias | public | `?search=` & `?jenis=` |
| GET | /api/v1/medias/{id} | public | detail + pengoleksi |
| GET | /api/v1/my-collection | auth (semua role) | koleksi milik user login |
| POST | /api/v1/medias/{id}/collection | auth (semua role) | 201 / 409 kalau sudah ada |
| DELETE | /api/v1/medias/{id}/collection | auth (semua role) | 200 / 404 |
| GET | /api/v1/studio/contents | auth + role:creator | konten milik creator |
| POST | /api/v1/studio/contents | auth + role:creator | form-data + `poster` (file) |
| GET | /api/v1/studio/contents/{id} | auth + role:creator | hanya konten miliknya (lainnya 403) |
| PATCH | /api/v1/studio/contents/{id} | auth + role:creator | JSON, atau **POST + `_method=PATCH`** kalau mengirim file |
| DELETE | /api/v1/studio/contents/{id} | auth + role:creator | file poster ikut dihapus |

Kode status: 401 = belum login / token salah / sudah logout, 403 = role tidak sesuai atau bukan pemilik konten, 422 = validasi gagal.

> Catatan: di Modul 4, `POST/PUT/DELETE /api/v1/medias` terbuka untuk siapa saja. Di Modul 5 operasi itu dipindah ke Creator Studio supaya hanya creator yang bisa mengubah katalog.

## Pengujian Postman

1. Import `postman/FlipPlay-Modul5.postman_collection.json`.
2. Authorization di collection = **Bearer Token `{{token}}`**. Request lain memakai *Inherit auth from parent*.
3. Request **Login** otomatis menyimpan token ke variabel `{{token}}` (lewat tab Tests), jadi tidak perlu copy-paste.
4. Request yang punya key `poster` (form-data, tipe File): pilih file gambar dulu sebelum Send.
   - "Upload file bukan gambar": pilih file `.txt`/`.pdf` → 422
   - "Upload gambar > 2MB": pilih gambar besar → 422
5. Jalankan folder berurutan 1 → 6. Sebelum demo ulang, jalankan `php artisan migrate:fresh --seed` (supaya register tidak bentrok email).
6. Buka `poster_url` dari respons di browser untuk menunjukkan file bisa diakses publik. Tunjukkan juga filenya di `storage/app/public/posters`.

## Catatan untuk sesi tanya jawab

- **Autentikasi vs otorisasi**: autentikasi = siapa kamu (login, JWT valid). Otorisasi = boleh apa (role `creator` untuk Studio, pemilik konten untuk edit/hapus).
- **Struktur JWT**: header (alg HS256), payload (klaim `sub` = id pengguna, `exp`, plus klaim custom `nama` & `role` dari `getJWTCustomClaims()`), signature (HMAC dengan `JWT_SECRET`). Bisa dicek di jwt.io.
- **Session vs token**: session disimpan di server dan dikirim lewat cookie. JWT disimpan client, dikirim lewat header `Authorization: Bearer <token>`, dan server cukup memverifikasi signature.
- **Logout di JWT**: token tidak bisa "dihapus" dari client, jadi `auth('api')->logout()` memasukkan token ke *blacklist* (disimpan di cache) sampai kedaluwarsa. Masa berlaku diatur `JWT_TTL` (60 menit).
- **Urutan middleware**: `auth:api` dulu (401 kalau tidak ada token), baru `role:creator` (403 kalau role salah).
- **Kenapa `storage:link`**: file disimpan di `storage/app/public` (tidak bisa diakses dari web). Symlink `public/storage` membuatnya bisa diakses lewat URL tanpa memindahkan file. Database hanya menyimpan path (`poster_path`).
- **Kenapa POST + `_method=PATCH` untuk upload**: PHP hanya mem-parsing `multipart/form-data` pada request POST. Laravel membaca `_method` untuk *method spoofing*.
- **CORS**: hanya berlaku di browser saat frontend beda origin (mis. React `localhost:5173` → API `127.0.0.1:8000`). Postman tidak terkena CORS. `supports_credentials=false` karena kita memakai Bearer token, bukan cookie.
