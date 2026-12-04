# Website & Admin Anggrek Bondowoso

PHP native + MySQL (XAMPP). Struktur mengikuti project toko kue dosen (`config/`, `assets/`, `uploads/produk/`).

## 1. Buat folder lewat Git Bash

```bash
cd /c/xampp/htdocs
mkdir anggrek-bondowoso && cd anggrek-bondowoso
mkdir config includes assets assets/img uploads uploads/produk admin database
git init
```

Lalu salin semua file dari zip ke folder tersebut (struktur sama persis).

## 2. Database di phpMyAdmin

1. Nyalakan **Apache** dan **MySQL** di XAMPP.
2. Buka http://localhost/phpmyadmin
3. Tab **Import** -> pilih `database/anggrek_bondowoso.sql` -> **Import**.
   (database `anggrek_bondowoso` dan tabel `admin`, `produk`, `produk_media` dibuat otomatis)

## 3. Sesuaikan koneksi

Edit `config/database.php` bila user/password MySQL berbeda (default XAMPP: root, tanpa password).

## 4. Buka

- Website : http://localhost/anggrek-bondowoso/
- Admin   : http://localhost/anggrek-bondowoso/admin/login.php
- Login   : `admin@anggrekbondowoso.com` / `admin123` (segera ganti)

## 5. Aset gambar (taruh di `assets/img/`)

| File | Dipakai di |
|---|---|
| `logo-ungu.svg`, `logo-putih.svg` | Logo (ganti dengan logo asli, nama file sama) |
| `hero.png` | Foto anggrek merah di Beranda |
| `tentang-beranda.jpg` | Foto kebun di Beranda |
| `toko.jpg` | Foto toko di halaman Tentang |
| `tentang-tanaman.png` | Foto pot anggrek di Tentang |
| `bunga-perawatan.png` | Bunga pink di halaman Perawatan |
| `bunga-kontak.png` | Bunga ungu di Hubungi Kami |
| `qr.png` | QR video tutorial |
| `login.jpg` | Foto kebun di halaman login admin |

Foto produk ditambah lewat **Dashboard Admin -> Produk -> Tambah/Edit** (JPG, PNG, MP4, maks 50MB).
Jika upload gagal, naikkan `upload_max_filesize` dan `post_max_size` ke 50M di `php.ini` XAMPP lalu restart Apache.
