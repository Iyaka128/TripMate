# TripMate Week 12 — Checklist Pengujian

- [ ] Jalankan `php artisan migrate`.
- [ ] Jalankan `php artisan storage:link`.
- [ ] Buka `/admin/destinations/create`.
- [ ] Tambahkan destinasi dengan gambar JPG/PNG/WEBP di bawah 2 MB.
- [ ] Pastikan file tersimpan di `storage/app/public/destinations`.
- [ ] Pastikan path tercatat pada kolom `image` tabel `destinations`.
- [ ] Pastikan gambar tampil pada halaman admin dan katalog homepage.
- [ ] Coba tanpa gambar saat tambah: Laravel harus menolak dan menampilkan pesan validasi.
- [ ] Coba file bukan gambar atau ukuran lebih dari 2 MB: Laravel harus menolak.
- [ ] Edit destinasi tanpa memilih gambar baru: gambar lama harus tetap tampil.
- [ ] Edit destinasi dengan gambar baru: gambar baru harus menggantikan gambar lama.
- [ ] Uji tambah, edit, dan hapus destinasi untuk memastikan CRUD tetap berjalan.
- [ ] Uji endpoint API dan autentikasi JWT Week 11.
