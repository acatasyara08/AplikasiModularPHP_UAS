# Project UAS Pemrograman Web

Nama: Tasyah Ramadani  
NIM: 312510223  
Kelas: I251B

## Deskripsi
Aplikasi pengelolaan artikel dan pengguna dengan PHP OOP, struktur modular, routing .htaccess, MySQL, dan Tailwind CSS.

## Struktur
index.php (router), class/ (Database, Form, Auth), module/ (auth, artikel, user, dashboard), template/, api/, assets/, database.sql

## Instalasi
Salin folder lab10_php_oop ke htdocs, nyalakan Apache dan MySQL, import database.sql lewat phpMyAdmin, lalu buka http://localhost/lab10_php_oop/ (butuh PHP 8 dan internet untuk CDN Tailwind).

## Akun Demo
Admin: admin@demo.com / admin123. User: user@demo.com / user12345.

## Fitur dan Screenshot
### Login
Masuk dengan email dan password; password diverifikasi dengan password_verify.

![Login](screenshot/01-login.png)

### Register
Akun baru otomatis mendapat role user.

![Register](screenshot/02-register.png)

### Dashboard
Halaman sambutan setelah login.

![Dashboard](screenshot/03-dashboard.png)

### Daftar Artikel
Admin melihat tombol kelola; user hanya membaca.

![Daftar Artikel](screenshot/04-artikel.png)

### Tambah Artikel
Khusus admin.

![Tambah Artikel](screenshot/05-tambah.png)

### Ubah Artikel
Khusus admin.

![Ubah Artikel](screenshot/06-ubah.png)

### Hapus Artikel
Khusus admin, dengan konfirmasi.

![Hapus Artikel](screenshot/07-hapus.png)

### Pencarian
Pencarian judul/isi memakai Fetch API.

![Pencarian](screenshot/08-cari.png)

### Pagination
10 artikel per halaman.

![Pagination](screenshot/09-pagination.png)

### CRUD Pengguna
Admin menambah, melihat, mengubah, dan menghapus pengguna.

![CRUD Pengguna](screenshot/10-pengguna.png)

### Hak Akses
User yang membuka halaman admin mendapat 403.

![Hak Akses](screenshot/11-403.png)

### Tampilan Mobile
Desain mobile-first dengan Tailwind CSS.

![Tampilan Mobile](screenshot/12-mobile.png)

## Video Demo
Link YouTube: (isi di sini)
