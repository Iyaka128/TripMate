# TripMate JWT Authentication — Week 11

Week 11 menambahkan autentikasi JWT pada REST API TripMate. Endpoint login menghasilkan Bearer Token, sedangkan endpoint destinasi dan profil pengguna dilindungi middleware JWT.

## Endpoint

| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| POST | `/api/login` | Tidak | Login dan memperoleh token |
| GET | `/api/me` | Bearer Token | Profil pengguna yang sedang login |
| GET | `/api/destinations` | Bearer Token | Daftar destinasi |
| POST | `/api/destinations` | Bearer Token | Membuat destinasi |
| GET | `/api/destinations/{id}` | Bearer Token | Detail destinasi |
| PUT/PATCH | `/api/destinations/{id}` | Bearer Token | Memperbarui destinasi |
| DELETE | `/api/destinations/{id}` | Bearer Token | Menghapus destinasi |

## Akun demo lokal

Akun berikut dibuat oleh `php artisan db:seed`:

- Email: `demo@tripmate.test`
- Password: `TripMate123!`

Akun ini hanya untuk pengujian lokal. Ganti atau hapus akun demo sebelum deployment.

## Menyiapkan project

Dari folder `tripmate-laravel`:

```bash
composer install
```

Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Jika `.env` sudah ada, jangan menyalinnya lagi. Lalu jalankan:

```bash
php artisan key:generate
```

Pastikan file `database/database.sqlite` tersedia dan `.env` berisi:

```env
DB_CONNECTION=sqlite
JWT_TTL=3600
```

Jalankan migration dan seeder:

```bash
php artisan migrate --seed
```

Jika database sudah berisi data Week 9/10, gunakan `php artisan migrate --seed` biasa. Jangan gunakan `migrate:fresh` karena akan menghapus seluruh tabel dan data.

Jalankan server:

```bash
php artisan serve
```

## Pengujian dengan Postman / Thunder Client

Semua request API sebaiknya menggunakan header:

```http
Accept: application/json
```

### 1. Login

`POST http://127.0.0.1:8000/api/login`

Body → raw → JSON:

```json
{
  "email": "demo@tripmate.test",
  "password": "TripMate123!"
}
```

Respons sukses `200` berisi `access_token`, `token_type` (`bearer`), `expires_in`, dan informasi pengguna.

### 2. Akses API dengan token

Salin nilai `access_token` dari respons login. Untuk endpoint yang dilindungi, tambahkan header:

```http
Authorization: Bearer PASTE_ACCESS_TOKEN_HERE
Accept: application/json
```

Contoh:

`GET http://127.0.0.1:8000/api/destinations`

### 3. Uji profil pengguna

`GET http://127.0.0.1:8000/api/me`

Gunakan header Bearer Token yang sama.

### 4. Uji skenario autentikasi

| Skenario | Hasil yang diharapkan |
|---|---|
| Login dengan email/password benar | 200 dan access token |
| Login dengan password salah | 401 |
| API destinasi tanpa token | 401 |
| API destinasi dengan token valid | 200 (jika data tersedia) |
| API dengan token rusak/kedaluwarsa | 401 |

## Cara kerja singkat

1. Client mengirim email dan password ke `/api/login`.
2. `AuthController` memeriksa password menggunakan `Hash::check`.
3. `JwtService` membuat token bertanda tangan HS256 dengan masa berlaku sesuai `JWT_TTL` (default satu jam).
4. Client mengirim token melalui header `Authorization: Bearer`.
5. `JwtAuthMiddleware` memeriksa signature dan expiry, lalu mengidentifikasi user.
6. Request diteruskan ke API destinasi hanya jika token valid.

## Catatan keamanan

- JWT ditandatangani dengan secret dari `JWT_SECRET`; jika kosong, konfigurasi lokal menggunakan `APP_KEY`.
- Untuk production, gunakan `JWT_SECRET` acak yang kuat dan simpan hanya di `.env` server.
- Jangan pernah commit `.env` atau membagikan token.
- Implementasi ini memvalidasi signature dan expiry. Token tidak memiliki mekanisme revoke/blacklist; token yang sudah diterbitkan tetap berlaku sampai kedaluwarsa.
