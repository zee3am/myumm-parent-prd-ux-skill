# Panduan Deploy — Vercel + Supabase (Direkomendasikan) & Alternatif PHP Hosting

---

## Opsi 1: Vercel (PHP Serverless) + Supabase (PostgreSQL)

> **Catatan:** Aplikasi sudah mendukung driver PostgreSQL (`pdo_pgsql` via `DATABASE_URL`) serta state berbasis cookie bertanda tangan HMAC (`myumm_state`) agar berjalan di arsitektur serverless Vercel.

### Langkah 1: Siapkan Database di Supabase
1. Buat project baru di [supabase.com](https://supabase.com) (gratis).
2. Buka menu **SQL Editor** di dashboard Supabase.
3. Jalankan isi file `database/schema.postgres.sql`, lalu jalankan isi file `database/seed.postgres.sql`.
4. Buka **Project Settings → Database** (atau tombol **Connect**), pilih tab **URI** (disarankan **Session pooler** untuk IPv4 compatibility di Vercel), lalu salin Connection String PostgreSQL Anda (`postgresql://postgres.<ref>:<password>@...`).

### Langkah 2: Deploy ke Vercel
1. Buka [vercel.com](https://vercel.com), klik **Add New → Project**, lalu impor repositori GitHub ini.
2. Pada bagian **Environment Variables**, tambahkan:
   - `DATABASE_URL` = *(tempel Connection String Supabase dari Langkah 1)*
   - `APP_SECRET` = *(string acak panjang untuk tanda tangan cookie state, mis. 32+ karakter)*
3. Klik **Deploy**. `vercel.json` akan otomatis menggunakan runtime `vercel-php@0.7.3`.
4. Setelah selesai, buka URL Vercel Anda (`/index.php` dan `/wireframe.php`).

---

## Opsi 2: Hosting PHP + MySQL Gratis (cPanel / hPanel / FTP)

1. Buat database MySQL di cPanel/hPanel, lalu impor `database/schema.sql` dan `database/seed.sql` lewat phpMyAdmin.
2. Unggah seluruh file repo ke `public_html/` (kecuali `.git/` dan `screenshots/`).
3. Salin `config.sample.php` menjadi `config.php` di server dan isi kredensial MySQL Anda.

---

## Opsi 3: Docker Compose (Lokal / VPS)

```bash
docker compose up --build
```
