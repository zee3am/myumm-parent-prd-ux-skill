# Panduan Deploy — myUMM Parent (PHP 8 + MySQL)

> **Catatan:** GitHub Pages hanya melayani file statis dan **tidak dapat menjalankan PHP/MySQL**. Gunakan hosting PHP gratis (seperti InfinityFree, 000webhost/Hostinger, ByetHost) atau layanan berbasis Docker (Render, Railway, Fly.io).

---

## Opsi 1: Hosting PHP Gratis (cPanel / hPanel / FTP)

1. **Buat Database MySQL di Panel Hosting:**
   - Buka menu **MySQL Databases** di cPanel/hPanel.
   - Buat database baru, buat user database, lalu hubungkan user tersebut ke database dengan hak akses penuh (`ALL PRIVILEGES`).
   - Catat `DB_HOST`, `DB_NAME`, `DB_USER`, dan `DB_PASS`.
2. **Impor Skema & Data Contoh:**
   - Buka **phpMyAdmin**, pilih database yang baru dibuat.
   - Masuk ke tab **Import**, unggah `database/schema.sql`, lalu unggah `database/seed.sql`.
3. **Unggah File Proyek:**
   - Unggah seluruh isi folder repo (kecuali `.git/` dan `screenshots/`) ke folder `public_html/` (atau `htdocs/`) via File Manager atau FTP.
4. **Buat `config.php` di Server:**
   - Salin `config.sample.php` menjadi `config.php` langsung di server, lalu isi nilai `db_host`, `db_name`, `db_user`, dan `db_pass` sesuai langkah 1.
5. **Uji Online:**
   - Buka `https://<domain-anda>/index.php` dan `https://<domain-anda>/wireframe.php`.

---

## Opsi 2: Layanan Berbasis Docker (Railway / Render / VPS)

1. Pastikan layanan mendukung `Dockerfile` dan MySQL add-on (atau `docker-compose.yml`).
2. Set environment variable: `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`.
3. Jalankan `database/schema.sql` dan `database/seed.sql` pada database target.
4. Deploy container dari `Dockerfile` (`php:8.2-apache`).
