# Inventaris Organisasi

Aplikasi berbasis PHP Native dan MySQL untuk mengelola data inventaris organisasi.

## Fitur Aplikasi
- Login dan Logout Admin
- Dashboard informasi inventaris
- Menampilkan data barang
- Menambahkan data barang
- Mengedit data barang
- Menghapus data barang
- Pencarian dan filter data barang
- Mencetak laporan inventaris

## Teknologi
- PHP 8.2
- MySQL
- HTML dan CSS
- Git dan GitHub
- GitHub Actions untuk pengujian otomatis (CI)

## Persyaratan
- XAMPP
- PHP 8.2 atau lebih baru
- Browser
- Git (opsional, jika ingin clone repository)

## Cara Menjalankan Aplikasi

1. Clone repository:
   ```bash
   git clone https://github.com/chrizhinta/inventaris_organisasi.git
   ```

2. Pindahkan folder proyek ke dalam direktori `htdocs` XAMPP.

3. Jalankan Apache dan MySQL melalui XAMPP.

4. Buka phpMyAdmin melalui:
   `http://localhost/phpmyadmin`

5. Buat database dengan nama:
   `inventaris_uas`

6. Import file `database.sql` ke database tersebut.

7. Buka aplikasi melalui browser:
   `http://localhost/inventaris_organisasi/`

## Akun Login Pengujian

- Username: `admin`
- Password: `admin123`

## Pengujian Otomatis

Pengujian dilakukan menggunakan PHP dengan menjalankan perintah:

```bash
php tests/test.php
```

Pengujian otomatis juga dijalankan melalui GitHub Actions setiap ada push ke branch `main` atau Pull Request menuju `main`.

## Repository

https://github.com/chrizhinta/inventaris_organisasi

---
Dibuat untuk memenuhi tugas pengembangan aplikasi dan penerapan GitHub Actions.
