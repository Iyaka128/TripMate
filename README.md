# Dokumentasi Sistem TripMate — Travel Web Portal

TripMate adalah sistem web portal eksplorasi dan reservasi destinasi wisata berbasis antarmuka modern yang memadukan prinsip Apple Design System dan framework Tailwind CSS.

---

## 1. Deskripsi dan Tujuan Sistem

Sistem TripMate dirancang sebagai platform terintegrasi satu pintu (one-stop portal) bagi calon wisatawan untuk:
1. Mempelajari dan memilih destinasi unggulan terverifikasi di Indonesia (Bali, Yogyakarta, Lombok).
2. Membandingkan tingkatan paket tur wisata (Liburan Hemat, Liburan Premium, dan Adventure Trip) secara transparan.
3. Melakukan konsultasi dan pemesanan perjalanan langsung dengan sistem pengisian pesan otomatis (auto-fill reservation).
4. Menerima umpan balik interaktif secara langsung melalui sistem notifikasi Dynamic Island.

---

## 2. Arsitektur dan Alur Kerja Sistem (System Workflow)

Sistem beroperasi dengan arsitektur frontend modular:

1. Modul Presentasi (User Interface Layer):
   Dibangun dengan HTML5 semantik dan utilitas Tailwind CSS yang telah dikompilasi secara optimal untuk memastikan waktu muat (load time) di bawah 1 detik.

2. Modul Logika Interaktif (Client-Side Logic Layer):
   Dijalankan oleh berkas script.js yang menangani:
   - Pemantauan posisi gulir layar (Scroll Spy & Navbar Elevation).
   - Pengalihan pemesanan paket wisata ke formulir kontak (Package Selection Dispatcher).
   - Penanganan status pengiriman formulir konsultasi (Form State Handler).
   - Manajemen antrean visual notifikasi (Dynamic Island Toast Controller).

3. Modul Desain Sistem (Design System Token):
   Dikonfigurasi melalui tailwind.config.js yang menetapkan variabel warna resmi Apple, font stack San Francisco, skala tipografi, serta elevasi bayangan halus.

---

## 3. Modul-Modul Fungsional Sistem

Sistem TripMate terdiri dari 8 modul utama:

### Modul 1: Navigasi dan Pemantau Status (Navigation & Scroll Spy)
- Komponen: header dan nav pada index.html.
- Fungsi: Menyediakan akses instan ke seluruh bagian portal dengan efek frosted glass. Pada perangkat bergerak (mobile), menu secara otomatis bertransformasi menjadi navigasi horizontal berkapsul tanpa memotong ruang pandang.
- Logika: script.js mendeteksi pergeseran koordinat vertikal jendela untuk memberikan efek elevasi serta memperbarui status tautan aktif (active state) secara real-time.

### Modul 2: Pameran Utama (Hero Keynote Showcase)
- Komponen: section id="home".
- Fungsi: Menampilkan pernyataan nilai utama (value proposition) sistem dengan tipografi berskala besar dan visual fotografi sinematik resolusi tinggi.
- Fitur Sistem: Menyajikan ringkasan metrik kredibilitas sistem (50+ Destinasi, 12.5k Wisatawan, 4.98 Rating Kepuasan, dan 24/7 Concierge).

### Modul 3: Katalog Destinasi Wisata (Destination Catalog Engine)
- Komponen: section id="destinasi".
- Fungsi: Menampilkan kartu informasi destinasi dengan parameter terstruktur: nama wilayah, ulasan penilaian (rating), deskripsi pengalaman, estimasi harga mulai, dan tautan eksplorasi.

### Modul 4: Mesin Keunggulan Bento Grid (Bento Value-Proposition Engine)
- Komponen: section id="keunggulan".
- Fungsi: Modul yang mengelompokkan 4 pilar sistem dalam tata letak kisi asimetris:
  - Kurasi Kualitas Bintang Lima (Eksklusivitas).
  - Pemesanan Cepat 60 Detik (Seamless Workflow).
  - Transparansi Biaya 100% (No Hidden Fees).
  - Pendampingan 24 Jam (24/7 Concierge Support).

### Modul 5: Manajemen Paket dan Perbandingan Tingkatan (Package Tiering Engine)
- Komponen: section id="paket".
- Fungsi: Menampilkan tiga tingkatan paket wisata dengan struktur harga per orang dan rincian fasilitas. Paket Liburan Premium diposisikan sebagai tingkatan unggulan (Pro Tier) dengan aksen visual khusus.
- Interaktivitas: Setiap tombol pemesanan terhubung ke logika JavaScript untuk memicu pengisian formulir secara otomatis.

### Modul 6: Narasi Filosofi dan Penjaminan Mutu (Editorial & Trust System)
- Komponen: section id="tentang".
- Fungsi: Menyampaikan visi platform serta menyajikan tiga indikator mutu: 99.8% Kepuasan Pelanggan, 150+ Mitra Resort, dan 100% Garansi Proteksi Perjalanan.

### Modul 7: Formulir Reservasi dan Saluran Bantuan (Customer Dispatch Subsystem)
- Komponen: section id="kontak".
- Fungsi: Menyediakan kanal komunikasi langsung (Email, WhatsApp, Respon Cepat) serta formulir pesan terstruktur dengan validasi input bawaan.

### Modul 8: Notifikasi Dinamis (Dynamic Island Notification Subsystem)
- Komponen: div id="appleToast" dan pengendali showToast() pada script.js.
- Fungsi: Menghadirkan umpan balik taktil di bagian atas layar untuk mengonfirmasi tindakan penting (pemilihan paket tur atau keberhasilan pengiriman pesan).

---

## 4. Pembaruan dan Peningkatan Sistem (System Updates & Enhancements)

Pembaruan sistem mencakup perancangan ulang arsitektur, refaktorisasi antarmuka, dan pengembangan fitur baru pada TripMate:

1. Migrasi Arsitektur ke Tailwind CSS:
   - Mengubah struktur styling konvensional menjadi utility-first framework berbasis Tailwind v3.4.
   - Menyusun konfigurasi tailwind.config.js dengan parameter desain Apple (warna Apple Blue #0071e3, radius squircle 24px dan 28px, serta font stack San Francisco).

2. Pembangunan Modul Bento Grid (Fitur Baru):
   - Merancang dan mengimplementasikan section keunggulan berbasis Bento Grid yang sebelumnya belum ada pada sistem awal.

3. Pengembangan Logika Interaktif script.js (Fitur Baru):
   - Menciptakan subsistem Dynamic Island Toast dengan animasi kurva pegas (spring easing).
   - Membangun fitur auto-fill pesan paket wisata ke form reservasi.
   - Mengimplementasikan pendeteksi navigasi aktif (Scroll Spy).
   - Menghadirkan penanganan status pengiriman formulir dengan feedback waktu nyata.

4. Desain Antarmuka Berstandar Apple:
   - Menerapkan material frosted glass (apple-glass) pada header.
   - Merestrukturisasi tata letak paket tur dengan pembedaan tingkatan standar vs pro.
   - Mengoptimalkan tipografi Swiss-Apple yang bersih, fungsional, dan bebas dari ornamen non-esensial.

5. Resolusi dan Integrasi Aset Gambar:
   - Mengatasi permasalahan tautan gambar kosong pada sistem awal dengan mengintegrasikan berkas gambar resolusi tinggi untuk seluruh destinasi dan latar hero.

---

## 5. Spesifikasi Teknologi Sistem

- Bahasa Markup: HTML5 Semantic
- Bahasa Gaya: CSS3, Tailwind CSS v3.4.17
- Bahasa Pemrograman Klien: Vanilla JavaScript (ECMAScript 2022+)
- Build Tool: Tailwind CLI (dikompilasi melalui Node.js)
- Font: Apple System Font (-apple-system, SF Pro Display, SF Pro Text), Plus Jakarta Sans

---

## 6. Struktur Berkas Sistem

```
TripMate-main/
|-- index.php             Implementasi PHP Prosedural & Server-Side Rendering (Week 5)
|-- index.html            Struktur dokumen HTML5 dengan utilitas Tailwind CSS (Week 4)
|-- script.js             Logika fungsional dan interaktivitas sistem
|-- tailwind.config.js    Konfigurasi token desain Apple (warna, radius, tipografi)
|-- input.css             Berkas sumber direktif Tailwind dan kelas utilitas kaca
|-- style.css             Berkas CSS akhir hasil kompilasi Tailwind CLI
|-- package.json          Konfigurasi dependensi dan perintah kompilasi sistem
|-- README.md             Dokumentasi teknis dan arsitektur sistem
`-- images/               Direktori aset visual resolusi tinggi
    |-- hero.jpg          Latar belakang pameran utama
    |-- bali.jpg          Visual destinasi Bali
    |-- yogyakarta.jpg    Visual destinasi Yogyakarta
    `-- lombok.jpg         Visual destinasi Lombok
```

---

## 7. Panduan Menjalankan dan Membangun Sistem

### Menjalankan Sistem
Buka berkas index.html langsung melalui peramban web modern (Google Chrome, Mozilla Firefox, Safari, atau Microsoft Edge).

### Menjalankan Perintah Kompilasi Tailwind CSS
Pastikan Node.js telah terpasang pada komputer:

```bash
# Memasang dependensi
npm install

# Menjalankan pemantauan berkas (mode pengembangan)
npm run dev

# Mengompilasi dan meminifikasi CSS untuk rilis produksi
npm run build
```

---

## 8. Troubleshooting & System Fixes Report

During system inspection and testing, the following issues were identified and resolved:

### 1. Missing Image Assets & Broken Links
* **Issue:** `index.html` referenced 4 image files (`hero.jpg`, `bali.jpg`, `yogyakarta.jpg`, `lombok.jpg`) under the `images/` directory; however, the `images/` directory was missing from the repository archive, resulting in broken image icons across the interface.
* **Resolution:**
  - Integrated high-resolution CDN images directly from Unsplash into `index.html` for immediate, high-speed asset delivery.
  - Added `onerror` fallback handlers to all `<img>` elements to gracefully fallback to local copies if offline.
  - Created the local `images/` directory and downloaded all 4 image assets as offline backups.

### 2. Missing Tailwind CSS Build Dependencies (`node_modules`)
* **Issue:** Node dependencies were not installed, preventing developers from building or watching Tailwind CSS via `npm run build`.
* **Resolution:** Executed `npm install` to install Tailwind CSS v3.4 dependencies, created `package-lock.json`, and successfully compiled and minified `style.css`.

### 3. Inactive Utility Links in Footer (Dead Links)
* **Issue:** The "Privacy" (Privasi) and "Terms" (Ketentuan) footer links pointed to `href="#"`, causing abrupt page jumps to top on click.
* **Resolution:** Added an event listener in `script.js` to intercept clicks and trigger tactile notifications using the Apple Dynamic Island toast notification system.

### 4. Client Script & API Health Verification
* **Verification:** Validated JavaScript execution and the external `Open-Meteo Geocoding API` integration, ensuring zero syntax or runtime errors in the browser console.

---

## 9. Procedural PHP & Server-Side Rendering (SSR) Implementation (Week 5)

In accordance with **Week 5: Procedural PHP & Server-Side Rendering (SSR)** requirements, all procedural PHP concepts are directly integrated into the primary **TripMate** website in [`index.php`](index.php):

### Architectural Structure in `index.php`:

1. **Section 1: Configuration Variables (`[PHP VARIABLES]`):**
   - Defined core site metadata including `$siteName`, `$siteTagline`, `$siteDescription`, `$contactEmail`, `$contactPhone`, and `$currentYear` (lines 17–23).
   - Structured hero metric indicators (`$heroMetrics`) for destinations, traveler count, satisfaction rating, and concierge support (lines 25–31).

2. **Section 2: Destination Catalog (`[PHP MULTIDIMENSIONAL ARRAY]`):**
   - Created the `$destinasiList` multidimensional array containing Bali, Yogyakarta, and Lombok with structured attributes: `nama`, `wilayah`, `deskripsi`, `harga`, `rating`, `kategori`, `status`, and `gambar` (lines 35–74).

3. **Section 3: Tour Packages Catalog (`[PHP MULTIDIMENSIONAL ARRAY]`):**
   - Created the `$paketWisata` multidimensional array representing Starter, Pro Experience, and Explorer tiers, featuring the boolean flag `is_popular` and a nested `fasilitas` array (lines 78–118).

4. **Section 4: Server-Side Form Handling (`[PHP BACKEND PROCESSING]`):**
   - Handles POST submissions (`$_SERVER['REQUEST_METHOD'] === 'POST'`), sanitizes input values (`htmlspecialchars`), and provides server-side feedback state (`$pesanStatus`) (lines 122–146).

5. **Section 5: Dynamic Server-Side Rendering (SSR) with Conditional Logic & Numbering:**
   - **Destination Grid (`#destinasi`):** Iterates over `$destinasiList` using a `foreach` loop, applies conditional status badges based on availability (`Tersedia` = green, `Hampir Penuh` = amber), and auto-formats ratings and numbering.
   - **Tour Packages Grid (`#paket`):** Automatically highlights the flagship Apple Pro tier using conditional logic (`if ($paket['is_popular'])`), applying distinct styling, borders, and badges.
   - **Footer Navigation:** Dynamically renders destination and package link lists directly from PHP arrays.

### Code Navigation & Comments in [`index.php`](index.php):
* **Variable & Data Definitions:** Search for `[PHP VARIABLES]` and `[PHP MULTIDIMENSIONAL ARRAY]` (lines 1–120).
* **POST Form Processing:** Search for `[PHP BACKEND PROCESSING]` (lines 122–146).
* **Destination SSR Grid:** Search for `[PHP SSR] KATALOG DESTINASI POPULER` (lines 240–310).
* **Package SSR Grid:** Search for `[PHP SSR] PAKET WISATA DENGAN CONDITIONAL PRO TIER` (lines 370–450).

### How to Run:
Run the built-in PHP development server in the project directory:
```bash
php -S localhost:8000
```
Then navigate to:
```text
http://localhost:8000/index.php
```

---

Hak Cipta Sistem (c) 2026 TripMate. Seluruh Hak Cipta Dilindungi Undang-Undang.

---

## 9. Struktur MVC (Week 6–7)

Proyek ini mempertahankan tampilan TripMate yang sudah ada, sambil memisahkan tanggung jawab kode menjadi Model, View, dan Controller.

```text
TripMate/
├── index.php
├── models/
│   └── Destination.php
├── controllers/
│   └── DestinationController.php
├── views/
│   └── home.php
├── index.html
├── script.js
├── style.css
└── input.css
```

- **Model — `models/Destination.php`**: class `Destination`, constructor, property `private`, getter, `getProfile()`, `toArray()`, dan sumber data destinasi melalui `Destination::all()`.
- **Controller — `controllers/DestinationController.php`**: menyiapkan konfigurasi dan data untuk View, memproses request `POST` formulir, memvalidasi email, lalu memanggil View.
- **View — `views/home.php`**: HTML dan presentasi. Tampilan menggunakan data yang disiapkan Controller.
- **Front Controller — `index.php`**: titik masuk aplikasi yang memanggil Controller.

### Alur MVC

```text
Browser request
    ↓
index.php
    ↓
DestinationController
    ↓
Destination model (object)
    ↓
Controller menyiapkan data
    ↓
views/home.php
    ↓
HTML TripMate di browser
```

### Menjalankan aplikasi MVC

Jalankan dari folder proyek:

```bash
php -S localhost:8000
```

Kemudian buka `http://localhost:8000/index.php`. **Gunakan `index.php`, bukan `index.html`**, agar PHP dan alur MVC dieksekusi oleh server. `index.html` dipertahankan sebagai versi frontend statis.

Form kontak dikirim menggunakan HTTP `POST` ke Controller. Server memvalidasi nama, email, dan pesan, lalu View menampilkan status hasil pemrosesan.

---

## 10. Versi Laravel (Week 9 — Laravel CRUD + ORM)

TripMate telah dipindahkan ke **Laravel 13** di folder [`tripmate-laravel/`](tripmate-laravel/):

- Database **SQLite** (`.env` → `DB_CONNECTION=sqlite`, file `database/database.sqlite`)
- **Migration** untuk 3 tabel: `destinations`, `packages`, `messages`
- **Model Eloquent**: `Destination`, `Package`, `Message` (ORM — `Model::all()`, `Model::create()`)
- **Controller**: `DestinationController@index`, `MessageController@store`
- **View Blade**: `resources/views/home.blade.php`
- **Route**: `GET /` (index) dan `POST /kontak` (simpan pesan ke database)
- **Seeder**: data 3 destinasi + 3 paket wisata

Menjalankan versi Laravel:

```bash
cd tripmate-laravel
composer install
cp .env.example .env && php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Dokumentasi lengkap: [`tripmate-laravel/README.md`](tripmate-laravel/README.md)

---

# TripMate — Week 10 (Controller, Routing, Validation & REST API)

Pada Week 10, pengembangan TripMate difokuskan pada pengelolaan data destinasi menggunakan Controller, penerapan Request Validation, serta pembuatan RESTful API menggunakan Laravel 13.

## 1. Controller-Based CRUD

Fitur CRUD destinasi dikelola melalui `DestinationController.php`:

- **Create** — menambahkan destinasi baru.
- **Read** — menampilkan daftar destinasi.
- **Update** — memperbarui informasi destinasi.
- **Delete** — menghapus destinasi.

Route CRUD didefinisikan pada `routes/web.php` dengan HTTP method GET, POST, PUT, dan DELETE.

View CRUD berada di `resources/views/destinations/`.

## 2. Request & Validation

Validasi diterapkan pada proses Create dan Update menggunakan `$request->validate()`.

Aturan validasi meliputi:
- Nama, wilayah, deskripsi, harga, kategori, dan gambar wajib diisi.
- Nama maksimal 100 karakter.
- Rating berupa angka dengan rentang 0–5.
- Status hanya menerima `Tersedia` atau `Hampir Penuh`.
- URL gambar harus valid.

Jika validasi gagal, pesan kesalahan ditampilkan pada form dan data tidak disimpan. Jika berhasil, data disimpan atau diperbarui menggunakan Eloquent.

## 3. RESTful API

REST API dibuat untuk menyediakan akses pengelolaan data destinasi dalam format JSON.

Controller API: `app/Http/Controllers/Api/DestinationApiController.php`

Route API: `routes/api.php`

| HTTP Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/destinations` | Menampilkan semua destinasi |
| POST | `/api/destinations` | Menambahkan destinasi |
| GET | `/api/destinations/{id}` | Menampilkan detail destinasi |
| PUT | `/api/destinations/{id}` | Memperbarui seluruh data |
| PATCH | `/api/destinations/{id}` | Memperbarui sebagian data |
| DELETE | `/api/destinations/{id}` | Menghapus destinasi |

Respons API menggunakan JSON dengan HTTP status code seperti `200`, `201`, `404`, dan `422`.

Dokumentasi API tersedia pada `API_DOCUMENTATION.md`.

## 4. Instalasi dan Menjalankan Project

### A. Persyaratan

Pastikan perangkat sudah memiliki:
- PHP 8.3 atau lebih baru.
- Composer.
- Git.
- VS Code (disarankan).

Pastikan ekstensi PHP berikut aktif pada `php.ini`:
- `openssl`
- `mbstring`
- `fileinfo`
- `curl`
- `pdo_sqlite`
- `sqlite3`

### B. Clone Repository

Buka terminal VS Code, kemudian jalankan:

```bash
git clone https://github.com/Iyaka128/TripMate.git
```

Masuk ke folder Laravel:

```bash
cd TripMate/tripmate-laravel
```

### C. Install Dependency

Jalankan Composer untuk mengunduh seluruh dependency Laravel:

```bash
composer install
```

### D. Konfigurasi Environment

Buat file `.env` berdasarkan `.env.example`.

Untuk Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Kemudian buat application key:

```bash
php artisan key:generate
```

**Catatan:** File `.env` tidak disimpan di GitHub karena berisi konfigurasi lokal dan application key. Setiap anggota yang melakukan clone harus membuat file tersebut sendiri.

### E. Konfigurasi Database SQLite

Pastikan konfigurasi database pada `.env` menggunakan:

```env
DB_CONNECTION=sqlite
```

Pastikan file database tersedia di:

```text
database/database.sqlite
```

Jika file belum tersedia, buat melalui PowerShell:

```powershell
New-Item database/database.sqlite -ItemType File
```

### F. Migration dan Seeder

Buat tabel database sekaligus mengisi data awal:

```bash
php artisan migrate --seed
```

Migration membuat tabel yang diperlukan, sedangkan Seeder memasukkan data awal destinasi dan paket wisata.

### G. Jalankan Aplikasi

Setelah seluruh konfigurasi selesai, jalankan:

```bash
php artisan serve
```

Buka browser dan akses:

**http://127.0.0.1:8000**

Aplikasi TripMate sekarang dapat digunakan secara lokal.

## 5. Pengujian Aplikasi

Pengujian dilakukan melalui:

- Halaman `/admin/destinations` untuk menguji CRUD.
- Form Create dan Update untuk menguji validasi.
- Endpoint `/api/destinations` untuk menguji RESTful API menggunakan browser atau Postman.

Untuk memeriksa seluruh route yang tersedia:

```bash
php artisan route:list
```

**Hasil Week 10:** TripMate telah memiliki fitur CRUD destinasi berbasis Controller, validasi input, dan RESTful API untuk pengelolaan data destinasi.


---

# TripMate — Week 11 (JWT Authentication for REST API)

Pada Week 11, pengembangan TripMate difokuskan pada penerapan **JSON Web Token (JWT) Authentication** untuk mengamankan REST API. Sistem autentikasi ini memastikan bahwa endpoint pengelolaan destinasi hanya dapat diakses oleh pengguna yang berhasil melakukan login dan menyertakan token yang valid.

## 1. Implementasi JWT Authentication

JWT digunakan sebagai mekanisme autentikasi berbasis token. Setelah pengguna mengirimkan email dan password yang valid, server akan menghasilkan token JWT yang dapat digunakan untuk mengakses endpoint API yang dilindungi.

Alur autentikasi:

1. Pengguna mengirimkan email dan password melalui endpoint login.
2. Server memvalidasi kredensial pengguna.
3. Jika valid, server menghasilkan JWT.
4. Client menyimpan token yang diterima.
5. Client mengirimkan token melalui HTTP Header `Authorization: Bearer <token>`.
6. Middleware memvalidasi token sebelum request diteruskan ke Controller.
7. Request dengan token tidak valid atau tanpa token akan ditolak.

JWT terdiri dari tiga bagian utama:
- **Header** — informasi algoritma dan tipe token.
- **Payload** — informasi klaim seperti identitas pengguna dan waktu kedaluwarsa.
- **Signature** — tanda tangan digital untuk memverifikasi keaslian token.

## 2. Komponen yang Diimplementasikan

| Komponen | Lokasi | Fungsi |
|---|---|---|
| JWT Service | `app/Services/JwtService.php` | Membuat dan memverifikasi token JWT menggunakan algoritma HS256 |
| JWT Middleware | `app/Http/Middleware/JwtAuthMiddleware.php` | Memeriksa token pada setiap request yang dilindungi |
| Auth Controller | `app/Http/Controllers/Api/AuthController.php` | Menangani login dan informasi pengguna |
| JWT Configuration | `config/jwt.php` | Mengatur secret key dan masa berlaku token |
| Middleware Registration | `bootstrap/app.php` | Mendaftarkan alias middleware `jwt` |
| API Routes | `routes/api.php` | Mengatur endpoint publik dan endpoint yang dilindungi |
| Demo User Seeder | `database/seeders/DemoUserSeeder.php` | Menyediakan akun demo untuk pengujian |

Token menggunakan algoritma **HMAC SHA-256 (HS256)** dan memiliki masa berlaku default selama 3600 detik atau 1 jam.

## 3. REST API Authentication Endpoints

### A. Login

Endpoint login dapat diakses tanpa token.

| Method | Endpoint | Fungsi |
|---|---|---|
| POST | `/api/login` | Memvalidasi kredensial dan menghasilkan JWT |

Contoh request JSON:

```json
{
    "email": "demo@tripmate.test",
    "password": "TripMate123!"
}
```

Contoh respons berhasil:

```json
{
    "message": "Login successful",
    "token": "JWT_TOKEN",
    "token_type": "Bearer",
    "expires_in": 3600,
    "user": {
        "id": 1,
        "name": "Demo User",
        "email": "demo@tripmate.test"
    }
}
```

Kredensial yang salah akan menghasilkan HTTP status `401 Unauthorized`.

### B. Protected Authentication Endpoint

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/me` | Menampilkan informasi pengguna yang sedang terautentikasi |

Endpoint ini hanya dapat diakses dengan JWT yang valid.

### C. Protected Destination API

Seluruh endpoint CRUD destinasi pada REST API Week 10 kini dilindungi oleh middleware JWT.

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/destinations` | Menampilkan semua destinasi |
| POST | `/api/destinations` | Menambahkan destinasi |
| GET | `/api/destinations/{id}` | Menampilkan detail destinasi |
| PUT | `/api/destinations/{id}` | Memperbarui seluruh data |
| PATCH | `/api/destinations/{id}` | Memperbarui sebagian data |
| DELETE | `/api/destinations/{id}` | Menghapus destinasi |

Untuk mengakses endpoint tersebut, client wajib menyertakan header:

```http
Authorization: Bearer JWT_TOKEN
Accept: application/json
```

## 4. Konfigurasi JWT

Konfigurasi JWT berada pada `config/jwt.php`.

Parameter konfigurasi:
- `JWT_TTL` — masa berlaku token dalam detik. Nilai default adalah `3600`.
- `JWT_SECRET` — secret key yang digunakan untuk menandatangani dan memverifikasi token.

Tambahkan konfigurasi berikut pada file `.env` jika ingin menggunakan secret JWT terpisah:

```env
JWT_TTL=3600
JWT_SECRET=your-secure-random-secret
```

Jika `JWT_SECRET` tidak diisi, implementasi menggunakan `APP_KEY` sebagai fallback.

**Catatan keamanan:** Gunakan secret yang kuat dan rahasia pada lingkungan produksi. Jangan mengunggah file `.env` atau secret key ke GitHub.

## 5. Panduan Menjalankan Project

Jika project baru saja di-clone, ikuti langkah instalasi pada bagian Week 10 terlebih dahulu.

Masuk ke folder Laravel:

```bash
cd TripMate/tripmate-laravel
```

Install dependency:

```bash
composer install
```

Buat file environment:

```powershell
Copy-Item .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

Pastikan konfigurasi database SQLite pada `.env`:

```env
DB_CONNECTION=sqlite
```

Pastikan file database `database/database.sqlite` tersedia. Jika belum ada, buat dengan PowerShell:

```powershell
New-Item database/database.sqlite -ItemType File
```

Jalankan migration dan seeder:

```bash
php artisan migrate --seed
```

Seeder akan memasukkan data awal aplikasi, termasuk akun demo untuk pengujian JWT.

Bersihkan cache konfigurasi:

```bash
php artisan optimize:clear
```

Jalankan server Laravel:

```bash
php artisan serve
```

Aplikasi dapat diakses melalui:

```text
http://127.0.0.1:8000
```

**Penting:** Gunakan `php artisan migrate --seed` untuk menyiapkan database baru. Hindari `php artisan migrate:fresh` pada database yang sudah berisi data karena perintah tersebut menghapus tabel dan data yang ada.

## 6. Akun Demo untuk Pengujian

Seeder menyediakan akun demo berikut:

| Field | Value |
|---|---|
| Email | `demo@tripmate.test` |
| Password | `TripMate123!` |

Akun ini digunakan untuk menguji proses login dan memperoleh JWT.

## 7. Pengujian Menggunakan Postman

Pengujian JWT dilakukan menggunakan Postman dengan tahapan berikut.

### A. Menguji Login Berhasil

1. Pilih method `POST`.
2. Masukkan URL:

   `http://127.0.0.1:8000/api/login`

3. Pilih tab **Body → raw → JSON**.
4. Masukkan email dan password akun demo.
5. Klik **Send**.

Hasil yang diharapkan:
- HTTP `200 OK`.
- Respons JSON berisi JWT dan informasi pengguna.

### B. Menguji Login Gagal

Gunakan password yang salah.

Hasil yang diharapkan:
- HTTP `401 Unauthorized`.
- Login ditolak oleh server.

### C. Menguji Protected API Tanpa Token

1. Pilih endpoint `GET /api/destinations`.
2. Jangan sertakan Authorization token.
3. Klik **Send**.

Hasil yang diharapkan:
- HTTP `401 Unauthorized`.
- Request ditolak karena tidak memiliki token.

### D. Menguji Protected API dengan Token Valid

1. Lakukan login terlebih dahulu.
2. Salin JWT dari respons login.
3. Buka tab **Authorization** pada Postman.
4. Pilih tipe **Bearer Token**.
5. Tempelkan JWT.
6. Kirim request ke `GET /api/destinations`.

Hasil yang diharapkan:
- HTTP `200 OK`.
- Server mengembalikan data destinasi dalam format JSON.

### E. Menguji Token Tidak Valid

Masukkan token yang tidak valid pada Authorization Bearer Token, kemudian kirim request ke endpoint yang dilindungi.

Hasil yang diharapkan:
- HTTP `401 Unauthorized`.
- Request ditolak oleh middleware JWT.

### F. Menguji Endpoint Informasi Pengguna

Kirim request:

```http
GET http://127.0.0.1:8000/api/me
```

Sertakan Bearer Token yang valid.

Hasil yang diharapkan:
- HTTP `200 OK`.
- Respons berisi informasi pengguna yang sedang login.

## 8. Hasil Pengujian dan Verifikasi

| Skenario Pengujian | Hasil yang Diharapkan |
|---|---|
| Login dengan kredensial benar | `200 OK` |
| Login dengan kredensial salah | `401 Unauthorized` |
| Akses API tanpa token | `401 Unauthorized` |
| Akses API dengan token valid | `200 OK` |
| Akses API dengan token tidak valid | `401 Unauthorized` |
| Mengakses `/api/me` dengan token valid | `200 OK` |

Untuk memeriksa route yang telah terdaftar:

```bash
php artisan route:list
```

## 9. Hasil Week 11

Implementasi Week 11 berhasil menambahkan sistem autentikasi JWT pada REST API TripMate.

Peningkatan yang telah diterapkan:
- Implementasi pembuatan dan verifikasi JWT menggunakan HS256.
- Endpoint login untuk menghasilkan token autentikasi.
- Middleware JWT untuk melindungi endpoint API.
- Endpoint `/api/me` untuk memperoleh informasi pengguna terautentikasi.
- Perlindungan seluruh endpoint CRUD destinasi dari akses tanpa autentikasi.
- Pengujian login, token valid, token tidak valid, dan akses tanpa token menggunakan Postman.

Dengan implementasi ini, REST API TripMate yang dikembangkan pada Week 10 kini memiliki mekanisme autentikasi untuk mengontrol akses terhadap data destinasi.

---

---

# TripMate — Week 12 (File Storage & File Upload)

Pada Week 12, pengembangan TripMate difokuskan pada penerapan **File Storage & File Upload** menggunakan Laravel. Fitur ini memungkinkan administrator mengunggah gambar destinasi, menyimpan file pada storage Laravel, menyimpan path file ke database, serta menampilkan gambar pada halaman pengelolaan dan katalog destinasi.

## 1. Penambahan Kolom Gambar

Migration `database/migrations/2026_12_07_000000_add_image_to_destinations_table.php` menambahkan kolom `image` bertipe string dan nullable pada tabel `destinations`.

Model `app/Models/Destination.php` memasukkan `image` ke dalam properti `$fillable`. Kolom `gambar` yang telah digunakan sebelumnya tetap dipertahankan untuk menjaga kompatibilitas data lama.

## 2. Form Upload Gambar

Form tambah dan edit destinasi tersedia pada:

- `resources/views/destinations/create.blade.php`
- `resources/views/destinations/edit.blade.php`

Kedua form menggunakan atribut `enctype="multipart/form-data"` agar browser dapat mengirim file ke Laravel.

Pada form tambah, gambar wajib diunggah. Pada form edit, gambar bersifat opsional sehingga gambar sebelumnya tetap digunakan apabila pengguna tidak memilih file pengganti.

## 3. Validasi File

Validasi upload diterapkan pada `app/Http/Controllers/DestinationController.php`:

```php
// Create
'image' => ['required', 'image', 'max:2048'],

// Update
'image' => ['nullable', 'image', 'max:2048'],
```

Ketentuan upload:

- File harus berupa gambar yang dikenali Laravel.
- Ukuran maksimum 2048 KB (2 MB).
- Gambar wajib tersedia ketika membuat destinasi baru.
- Gambar boleh dikosongkan ketika memperbarui destinasi.

## 4. Penyimpanan File

File gambar disimpan menggunakan Laravel Storage:

```php
$path = $request->file('image')->store('destinations', 'public');
```

File fisik disimpan pada `storage/app/public/destinations/`. Path relatif disimpan pada kolom `destinations.image`.

Ketika gambar diganti, file lama pada public disk dihapus dan path gambar baru disimpan. Ketika destinasi dihapus, file gambar yang terkait juga dihapus.

## 5. Menampilkan Gambar

Buat symbolic link dari direktori publik Laravel ke public storage:

```bash
php artisan storage:link
```

Gambar ditampilkan menggunakan URL publik:

```php
asset('storage/' . $destination->image)
```

Integrasi tampilan terdapat pada:

- `resources/views/destinations/index.blade.php` — tabel pengelolaan destinasi.
- `resources/views/destinations/edit.blade.php` — pratinjau gambar saat mengedit.
- `resources/views/home.blade.php` — kartu destinasi pada homepage.

Untuk data lama yang belum memiliki path `image`, tampilan tetap menggunakan field `gambar`.

## 6. Menjalankan Week 12

Masuk ke direktori Laravel:

```bash
cd TripMate/tripmate-laravel
```

Jalankan migration, buat symbolic link storage, lalu jalankan server:

```bash
php artisan migrate
php artisan storage:link
php artisan serve
```

Buka halaman pengelolaan destinasi:

`http://127.0.0.1:8000/admin/destinations`

**Catatan:** Gunakan `php artisan migrate` untuk menerapkan migration baru pada database yang sudah digunakan. Jangan menggunakan `php artisan migrate:fresh` pada database berisi data karena perintah tersebut menghapus tabel dan data.

## 7. Pengujian Week 12

Checklist pengujian tersedia pada `tripmate-laravel/WEEK12_TESTING.md`.

Skenario pengujian meliputi:

- Upload gambar valid saat menambah destinasi.
- Penolakan file bukan gambar dan file lebih dari 2 MB.
- Penyimpanan file pada public disk dan path pada database.
- Penayangan gambar pada halaman admin dan homepage.
- Mempertahankan gambar lama ketika form edit tidak menerima file baru.
- Mengganti gambar lama dengan gambar baru.
- Memastikan CRUD destinasi tetap berjalan.
- Memastikan REST API dan autentikasi JWT Week 11 tetap tersedia.

## 8. Hasil Week 12

Implementasi Week 12 mengintegrasikan proses upload gambar ke dalam CRUD destinasi TripMate. File gambar disimpan pada Laravel public storage, path-nya dicatat pada database, dan gambar dapat ditampilkan pada halaman pengelolaan maupun katalog homepage. Fitur CRUD dan autentikasi JWT yang telah dikembangkan pada minggu sebelumnya tetap dipertahankan.
