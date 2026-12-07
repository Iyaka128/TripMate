# TripMate Laravel


## Week 12 — File Storage & File Upload

Fitur unggah gambar terintegrasi pada CRUD Destinasi TripMate.

### Alur unggah gambar
1. Form tambah/edit destinasi mengirim file menggunakan `multipart/form-data`.
2. Laravel menerima file melalui `$request->file('image')`.
3. File divalidasi sebagai gambar dengan batas ukuran 2048 KB.
4. File disimpan pada disk `public` di direktori `destinations/`.
5. Path relatif disimpan pada kolom `destinations.image` (dan disalin ke kolom `gambar` lama untuk kompatibilitas).
6. Gambar ditampilkan melalui URL `storage/` pada katalog dan halaman pengelolaan.

### Menjalankan migration dan public storage

```bash
php artisan migrate
php artisan storage:link
```

Pastikan direktori `storage/app/public` dapat ditulis oleh proses PHP. Jangan menjalankan `migrate:fresh` karena perintah tersebut menghapus seluruh tabel dan data.

### Validasi
- Tambah destinasi: gambar wajib diunggah.
- Edit destinasi: unggah gambar bersifat opsional; gambar sebelumnya dipertahankan jika tidak ada file baru.
- File harus berupa gambar yang dikenali Laravel.
- Ukuran maksimal 2048 KB (2 MB).

### Lokasi penyimpanan
- File fisik: `storage/app/public/destinations/`
- URL publik: `public/storage/destinations/...`
- Path database: contoh `destinations/xxxxxxxx.jpg`

Data destinasi lama tetap dapat ditampilkan: jika kolom `image` masih kosong, tampilan menggunakan nilai URL/path pada kolom `gambar`.
