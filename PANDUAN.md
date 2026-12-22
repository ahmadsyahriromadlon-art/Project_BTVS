# BTVS - Sistem Manajemen Kos (Laravel + MySQL, localhost)

Paket ini berisi **kode aplikasi (overlay)** yang ditempel ke project Laravel baru.
Komposer/Laravel tidak ikut dibundel, jadi buat project dasarnya dulu.

## Yang dibutuhkan
PHP 8.2+, Composer, MySQL (XAMPP / Laragon), VS Code.

## Langkah (di terminal VS Code)
1. Buat project Laravel:
   composer create-project laravel/laravel btvs
   cd btvs
2. Salin isi folder ini ke dalam folder `btvs` (timpa file yang sama):
   app/, database/, resources/, routes/web.php
   (`routes/web.php` dan `app/Models/User.php` akan menimpa bawaan Laravel.)
3. Nyalakan MySQL di XAMPP/Laragon, lalu buat database kosong `btvs_kos`
   (phpMyAdmin -> New -> btvs_kos, collation utf8mb4_unicode_ci).
4. Buka `.env`, ganti bagian DB sesuai `env-contoh.txt`.
5. Jalankan:
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve
6. Buka http://localhost:8000

### Alternatif tanpa migrate
Import `database/sql/btvs_kos.sql` lewat phpMyAdmin, lalu lewati `php artisan migrate`
(tetap jalankan `storage:link` dan `serve`). Jangan pakai keduanya sekaligus.

## Akun demo (password: password123)
- Pemilik: admin@btvs.test
- Penghuni: budi@btvs.test

## 10 fitur
1. Login/logout + hak akses berbasis peran (pemilik / penghuni)
2. Dashboard (statistik pemilik, ringkasan penghuni)
3. Manajemen kamar + status (kosong / terisi / perawatan)
4. Halaman publik ketersediaan kamar untuk calon penghuni (filter status, harga, fasilitas)
5. Data penghuni + KTP terpusat (membuat akun login, otomatis set status kamar)
6. Keluhan: penghuni mengajukan & lihat riwayat; pemilik ubah status + tanggapan
7. Pengumuman & tata tertib (kelola oleh pemilik, tampil di halaman publik & dashboard penghuni)
8. Pendaftaran mandiri calon penghuni (akun dan profil dibuat otomatis tanpa harus bertemu pemilik; akun langsung dapat mengajukan kamar)
9. Permohonan kamar (calon penghuni memilih kamar kosong, pemilik menyetujui/menolak; kamar baru berstatus terisi setelah disetujui)
10. Tagihan dan pencatatan pembayaran bulanan (pemilik membuat tagihan dari tarif kamar, penghuni melihat riwayat, pemilik menandai pembayaran lunas)

## Catatan
- Setelah menambahkan fitur, jalankan `php artisan migrate` agar tabel permohonan/pembayaran dan profil pendaftaran tersedia.
- Deploy Vercel akan menjalankan migrasi Laravel saat cold start sebelum menerima request.
- Untuk Vercel, gunakan database MySQL/MariaDB online yang persisten, bukan SQLite lokal atau `/tmp`. Tambahkan `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di Project Settings → Environment Variables, lalu deploy ulang.
- Vercel menggunakan filesystem sementara. Data yang disimpan ke SQLite di sana dapat hilang atau berbeda antar-instance; pendaftaran jangan digunakan sebelum koneksi database online terpasang.
- Jika memakai SQL manual, impor `database/sql/btvs_kos.sql` yang sudah mencakup tabel fitur baru.
- Ubah password demo sebelum dipakai di hosting sungguhan.
