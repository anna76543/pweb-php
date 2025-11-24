# Aplikasi To-Do List Sederhana

Aplikasi web sederhana untuk mengelola daftar tugas menggunakan PHP dan MySQL.

## Fitur
- Menambahkan tugas baru
- Melihat daftar tugas
- Menandai tugas sebagai selesai
- Mengedit tugas
- Menghapus tugas

## Prasyarat
- Web server dengan PHP (misalnya XAMPP, WAMP, Laragon)
- MySQL atau MariaDB
- Browser web

## Instalasi

### Cara 1: Menggunakan skrip PHP
1. Pastikan kamu memiliki web server dengan PHP dan MySQL (seperti XAMPP, WAMP, atau Laragon)
2. Letakkan folder ini di direktori web server kamu (misalnya htdocs untuk XAMPP)
3. Jalankan skrip `setup_database.php` di browser untuk membuat database dan tabel:
   ```
   http://localhost/tugas-php/todo_list/setup_database.php
   ```
4. Buka `index.php` di browser untuk mulai menggunakan aplikasi:
   ```
   http://localhost/tugas-php/todo_list/index.php
   ```

### Cara 2: Menggunakan file SQL
1. Buka aplikasi database kamu (seperti phpMyAdmin di Laragon)
2. Buat database baru dengan nama `todo_list_db`
3. Import file `database.sql` ke database yang telah dibuat
4. Sesuaikan konfigurasi di `config.php` jika diperlukan:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'todo_list_db');
   ```
5. Buka `index.php` di browser untuk mulai menggunakan aplikasi

## Struktur File
- `config.php` - Pengaturan koneksi database
- `index.php` - Halaman utama untuk melihat dan mengelola tugas
- `tambah.php` - Skrip untuk menambahkan tugas baru
- `edit.php` - Halaman untuk mengedit tugas
- `setup_database.php` - Skrip untuk membuat database dan tabel
- `create_table.php` - Alternatif skrip untuk membuat tabel
- `database.sql` - File SQL untuk membuat database dan tabel
- `README.md` - Dokumentasi ini

## Konfigurasi Database
Secara default, aplikasi ini diatur untuk terhubung ke database MySQL lokal dengan:
- Host: localhost
- Username: root
- Password: (kosong)
- Database Name: todo_list_db

Jika kamu menggunakan konfigurasi MySQL yang berbeda, ubahlah konstanta di `config.php` sesuai dengan pengaturan kamu.

## Struktur Tabel
Tabel `todos` memiliki kolom-kolom berikut:
- `id`: ID unik untuk setiap tugas (auto increment)
- `task`: Teks dari tugas yang harus dilakukan
- `is_completed`: Status penyelesaian tugas (0 = belum, 1 = selesai)
- `created_at`: Tanggal dan waktu pembuatan tugas (diisi otomatis)

## Penggunaan
1. Buka halaman `index.php` di browser
2. Gunakan form di bagian atas untuk menambahkan tugas baru
3. Gunakan tombol "Selesai" untuk menandai tugas sebagai selesai
4. Gunakan tombol "Edit" untuk mengedit tugas
5. Gunakan tombol "Hapus" untuk menghapus tugas