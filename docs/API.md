# Dokumentasi API FlipPlay

Base URL: `http://127.0.0.1:8000/api`

Endpoint dengan Auth "Ya" membutuhkan header:

```
Authorization: Bearer <access_token>
```

Token didapat dari `POST /auth/login` dan berlaku 60 menit.

## Daftar endpoint

### Autentikasi

| Method | Endpoint | Auth | Role | Deskripsi |
|---|---|---|---|---|
| POST | `/auth/register` | Tidak | - | Mendaftarkan akun baru |
| POST | `/auth/login` | Tidak | - | Login, mengembalikan token JWT |
| GET | `/me` | Ya | user, creator | Profil pengguna yang login (alias: `/auth/me`) |
| POST | `/auth/logout` | Ya | user, creator | Logout, token tidak bisa dipakai lagi |
| POST | `/auth/refresh` | Ya | user, creator | Menukar token lama dengan token baru |

### Katalog dan koleksi

| Method | Endpoint | Auth | Role | Deskripsi |
|---|---|---|---|---|
| GET | `/v1/medias` | Tidak | - | Daftar konten, terbaru di atas. Filter: `?search=` dan `?jenis=` |
| GET | `/v1/medias/{id}` | Tidak | - | Detail satu konten |
| GET | `/v1/my-collection` | Ya | user, creator | Koleksi milik pengguna yang login |
| POST | `/v1/medias/{id}/collection` | Ya | user, creator | Menambahkan konten ke koleksi |
| DELETE | `/v1/medias/{id}/collection` | Ya | user, creator | Menghapus konten dari koleksi |
| GET | `/v1/my-ratings` | Ya | user, creator | Semua rating milik pengguna yang login |
| GET | `/v1/medias/{id}/rating` | Ya | user, creator | Rating milik sendiri untuk satu konten (404 jika belum ada) |
| POST | `/v1/medias/{id}/rating` | Ya | user, creator | Memberi rating (409 jika sudah pernah) |
| PUT | `/v1/medias/{id}/rating` | Ya | user, creator | Mengubah rating milik sendiri |
| DELETE | `/v1/medias/{id}/rating` | Ya | user, creator | Menghapus rating milik sendiri |

Body `POST` dan `PUT` rating: `{ "nilai": 4 }`. Nilai wajib bilangan bulat 1 (Sangat buruk), 2 (Buruk), 3 (Cukup), 4 (Baik), atau 5 (Sangat baik). Selain itu dijawab 422.

### Creator Studio

Creator hanya bisa melihat, mengubah, dan menghapus konten miliknya sendiri.

| Method | Endpoint | Auth | Role | Deskripsi |
|---|---|---|---|---|
| GET | `/v1/studio/contents` | Ya | creator | Daftar konten milik creator |
| POST | `/v1/studio/contents` | Ya | creator | Menambah konten, mendukung upload poster |
| GET | `/v1/studio/contents/{id}` | Ya | creator | Detail konten milik creator |
| PATCH | `/v1/studio/contents/{id}` | Ya | creator | Mengubah konten. Jika mengirim file: `POST` dengan field `_method=PATCH` |
| DELETE | `/v1/studio/contents/{id}` | Ya | creator | Menghapus konten beserta file posternya |

## Isi request

### `POST /auth/register` (JSON)

| Field | Aturan |
|---|---|
| `nama` | wajib, maksimal 100 karakter |
| `email` | wajib, format email, belum terdaftar |
| `password` | wajib, minimal 8 karakter |
| `password_confirmation` | wajib, sama dengan `password` |

Role tidak bisa dipilih saat daftar. Akun baru selalu `user`, dan field `role` yang dikirim diabaikan.

### `POST /auth/login` (JSON)

| Field | Aturan |
|---|---|
| `email` | wajib, format email |
| `password` | wajib |

### `POST` dan `PATCH /v1/studio/contents` (`multipart/form-data`)

Pada `PATCH`, hanya field yang dikirim yang berubah. Jika `poster` tidak dikirim, poster lama tetap dipakai.

| Field | Aturan |
|---|---|
| `judul` | wajib, maksimal 255 karakter, belum dipakai konten lain |
| `jenis` | wajib: `film`, `series`, `anime`, `dokumentasi`, atau `lainnya` |
| `genre` | opsional, maksimal 100 karakter |
| `deskripsi` | opsional |
| `tahun_rilis` | opsional, 1900 sampai tahun ini |
| `poster` | opsional, file JPG, PNG, atau WEBP, maksimal 2 MB |

## Contoh respons

Login berhasil (200):

```json
{
  "success": true,
  "message": "Login berhasil",
  "data": {
    "user": { "id": 1, "nama": "Andi Subarjo", "email": "andi@example.com", "role": "creator" },
    "access_token": "eyJ0eXAiOiJKV1QiLCJhbGciOi...",
    "token_type": "bearer",
    "expires_in": 3600
  }
}
```

Konten berhasil dibuat (201):

```json
{
  "success": true,
  "message": "Konten berhasil dibuat",
  "data": {
    "id": 4,
    "judul": "Senja di Kota Malang",
    "jenis": "series",
    "genre": "drama",
    "deskripsi": null,
    "tahun_rilis": 2025,
    "poster_path": "posters/W5cZjWo2zi13.png",
    "poster_url": "http://127.0.0.1:8000/storage/posters/W5cZjWo2zi13.png",
    "creator": { "id": 1, "nama": "Andi Subarjo" },
    "created_at": "2026-12-17 03:50:00",
    "updated_at": "2026-12-17 03:50:00"
  }
}
```

Validasi gagal (422):

```json
{
  "message": "Judul wajib diisi. (and 1 more error)",
  "errors": {
    "judul": ["Judul wajib diisi."],
    "jenis": ["Jenis wajib dipilih."]
  }
}
```

## Kode status

| Kode | Arti |
|---|---|
| 200 | Berhasil |
| 201 | Data berhasil dibuat |
| 401 | Token tidak ada, tidak valid, kedaluwarsa, atau sudah logout. Pada login: email atau password salah |
| 403 | Role tidak sesuai, atau konten milik creator lain |
| 404 | Data atau endpoint tidak ditemukan |
| 409 | Konten sudah ada di koleksi |
| 422 | Validasi gagal |
| 429 | Terlalu banyak percobaan. Login dibatasi 5 kali per menit per email dan IP, daftar 10 kali per menit per IP. Lihat header `Retry-After` |
