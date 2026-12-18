# REST API Katalog Film

**Mahasiswa:** Asher Atha Nathanael

**NPM:** 011240028

**Institusi:** Institut Teknologi dan Bisnis PalComTech

REST API JSON untuk studi kasus Katalog Film menggunakan Laravel dan Laravel Sanctum. Project ini menyediakan autentikasi token, CRUD resource `films`, validasi terstruktur, dan error handling JSON.

## Teknologi

- Laravel 13
- Laravel Sanctum 4
- Eloquent ORM
- Form Request
- API Resource
- SQLite untuk pengujian lokal

## Instalasi

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Konfigurasikan database pada `.env`, lalu jalankan:

```powershell
php artisan migrate --seed
php artisan serve
```

API tersedia pada `http://127.0.0.1:8000/api`.

## Skema Tabel `films`

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT UNSIGNED | Primary key |
| title | VARCHAR(255) | Judul film, wajib |
| genre | VARCHAR(100) | Genre film, wajib |
| duration | UNSIGNED SMALLINT | Durasi dalam menit, 1-1000 |
| created_at | TIMESTAMP | Waktu dibuat |
| updated_at | TIMESTAMP | Waktu diperbarui |

## Daftar Endpoint

| Method | URL | Hak Akses | Status |
|---|---|---|---|
| POST | `/api/register` | Public | 201, 422 |
| POST | `/api/login` | Public | 200, 401, 422 |
| GET | `/api/profile` | Token | 200, 401 |
| POST | `/api/logout` | Token | 200, 401 |
| GET | `/api/films` | Public | 200 |
| GET | `/api/films/{id}` | Public | 200, 404 |
| POST | `/api/films` | Token | 201, 401, 422 |
| PUT | `/api/films/{id}` | Token | 200, 401, 404, 422 |
| PATCH | `/api/films/{id}` | Token | 200, 401, 404, 422 |
| DELETE | `/api/films/{id}` | Token | 204, 401, 404 |

## Contoh Request

### Register

```json
POST /api/register
{
  "name": "Mahasiswa Demo",
  "email": "mahasiswa.demo@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

### Login

```json
POST /api/login
{
  "email": "mahasiswa.demo@example.com",
  "password": "password123"
}
```

Gunakan `access_token` dari response dengan header `Authorization: Bearer <ACCESS_TOKEN>`.

### Create Film

```json
POST /api/films
{
  "title": "The Test Movie",
  "genre": "Drama",
  "duration": 98
}
```

### Update dan Partial Update

```json
PUT /api/films/1
{
  "title": "Film Updated",
  "genre": "Sci-Fi",
  "duration": 105
}
```

```json
PATCH /api/films/1
{
  "duration": 110
}
```

## Contoh Response

```json
{
  "data": {
    "id": 1,
    "title": "Laskar Pelangi",
    "genre": "Drama",
    "duration": 125,
    "duration_unit": "minutes",
    "created_at": "2026-12-18T08:00:00+07:00",
    "updated_at": "2026-12-18T08:00:00+07:00"
  }
}
```

Contoh error:

- `401`: `{"message":"Unauthenticated. Token tidak valid atau tidak ditemukan."}`
- `404`: `{"message":"Data tidak ditemukan."}`
- `422`: `{"message":"Data yang dikirim tidak valid.","errors":{"title":["Judul film wajib diisi."]}}`

## Pengujian

```powershell
php artisan test
php artisan route:list --path=api
```

Postman:

1. Import `postman/Katalog_Film_API.postman_collection.json`.
2. Jalankan migration dan seeder.
3. Jalankan request secara berurutan.
4. Lengkapi screenshot sesuai `docs/screenshots/CHECKLIST.md`.

## 18 Skenario

| No. | Skenario | Screenshot |
|---|---|---|
| 1 | Registrasi berhasil | [01_register_berhasil.png](docs/screenshots/01_register_berhasil.png) |
| 2 | Registrasi email duplikat | [02_register_email_duplikat.png](docs/screenshots/02_register_email_duplikat.png) |
| 3 | Login berhasil | [03_login_berhasil.png](docs/screenshots/03_login_berhasil.png) |
| 4 | Login password salah | [04_login_password_salah.png](docs/screenshots/04_login_password_salah.png) |
| 5 | Daftar film | [05_daftar_film.png](docs/screenshots/05_daftar_film.png) |
| 6 | Detail film | [06_detail_film.png](docs/screenshots/06_detail_film.png) |
| 7 | Tambah tanpa token | [07_tambah_tanpa_token.png](docs/screenshots/07_tambah_tanpa_token.png) |
| 8 | Tambah dengan token | [08_tambah_dengan_token.png](docs/screenshots/08_tambah_dengan_token.png) |
| 9 | Tambah tidak valid | [09_tambah_data_tidak_valid.png](docs/screenshots/09_tambah_data_tidak_valid.png) |
| 10 | PUT film | [10_update_put.png](docs/screenshots/10_update_put.png) |
| 11 | PATCH film | [11_update_patch.png](docs/screenshots/11_update_patch.png) |
| 12 | ID tidak tersedia | [12_id_tidak_tersedia.png](docs/screenshots/12_id_tidak_tersedia.png) |
| 13 | Hapus film | [13_hapus_film.png](docs/screenshots/13_hapus_film.png) |
| 14 | Film setelah dihapus | [14_film_setelah_dihapus.png](docs/screenshots/14_film_setelah_dihapus.png) |
| 15 | Profile token valid | [15_profile_token_valid.png](docs/screenshots/15_profile_token_valid.png) |
| 16 | Profile token palsu | [16_profile_token_palsu.png](docs/screenshots/16_profile_token_palsu.png) |
| 17 | Logout | [17_logout.png](docs/screenshots/17_logout.png) |
| 18 | Profile setelah logout | [18_profile_setelah_logout.png](docs/screenshots/18_profile_setelah_logout.png) |

## Keamanan

Jangan commit `.env`, kredensial database, password asli, atau access token asli. File `.env` sudah dicantumkan dalam `.gitignore`. Gunakan placeholder dan akun dummy untuk dokumentasi serta pengujian.
