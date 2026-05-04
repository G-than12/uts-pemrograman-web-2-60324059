# Sistem Manajemen Kategori Buku (UTS Pemrograman Web 2)

**Nama:** Gathan Hilabi  
**NIM:** 60324059

## Deskripsi
Aplikasi web sederhana untuk mengelola Kategori Buku di perpustakaan. Dibangun menggunakan PHP native, MySQL, dan Bootstrap 5. Dilengkapi dengan fitur CRUD lengkap (Create, Read, Update, Delete), validasi form server-side, serta keamanan berbasis *Prepared Statements*.

## Cara Instalasi
1. Clone / Download repository ini ke dalam folder `www` (jika menggunakan Laragon) 'htdocs' (jika menggunakan XAMPP).
2. Ubah nama folder menjadi `uts_60324059`.
3. Buka phpMyAdmin, buat database dengan nama `uts_perpustakaan_60324059`.
4. Import file `database_backup.sql` yang ada di dalam repository ini ke database tersebut.
5. Buka file `config/database.php` dan pastikan konfigurasi `DB_NAME` sesuai.
6. Buka browser dan jalankan: `http://localhost/uts_60324059/index.php`

## Struktur Folder
- `/config` : Berisi konfigurasi koneksi database
- `index.php` : Halaman utama (Read)
- `create.php` : Halaman tambah data
- `edit.php` : Halaman edit data
- `delete.php` : Skrip pemrosesan hapus data
- `database_backup.sql` : Export database