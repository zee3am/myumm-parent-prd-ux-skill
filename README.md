# myUMM Parent — Prototype Keuangan (Repo B: PRD + UX Skill)

- **Link Website:** https://myumm-parent-prd-ux-skill-85t4.vercel.app/ (Wireframe 7 layar: https://myumm-parent-prd-ux-skill-85t4.vercel.app/wireframe.php)
- **Status:** Prototype tugas kuliah Rekayasa Interaksi (bukan aplikasi resmi kampus). Seluruh data mahasiswa, nominal tagihan, dan nomor referensi adalah **data contoh (dummy)**.

---

## 1. Dokumen UX Skill

Repositori ini dibangun menggunakan pendekatan **PRD + UX Skill** dengan spesifikasi berikut sebelum implementasi:
- [UX-SPEC.md](UX-SPEC.md) — persona, kebutuhan N1–N5, UXR-1–5, user journey, user flow, dan prinsip UX.
- [DESIGN-SYSTEM.md](DESIGN-SYSTEM.md) — design tokens, kontras warna, tipografi ≥ 16 px, area sentuh ≥ 44 px, dan komponen.
- [INTERACTION-SPEC.md](INTERACTION-SPEC.md) — transisi antarlayar, state komponen, penanganan error/empty state, dan aturan microcopy.
- [ACCEPTANCE-CRITERIA.md](ACCEPTANCE-CRITERIA.md) — kriteria Given/When/Then dan Wireframe Checklist.
- [AGENTS.md](AGENTS.md) — aturan agen AI untuk menjaga konsistensi desain & keamanan.
- [ACCEPTANCE-RESULT.md](ACCEPTANCE-RESULT.md) & [COMPARISON.md](COMPARISON.md) — hasil uji browser dan perbandingan nyata dengan Repo A.

---

## 2. Konteks Produk & PRD

- **Produk:** myUMM Parent, aplikasi untuk orang tua/wali mahasiswa. Fokus: alur membayar tagihan semester anak pada menu Keuangan.
- **Persona:** Bu Ratna (nama samaran), ± 45 tahun, orang tua/wali mahasiswa, kemampuan teknologi menengah, memakai ponsel, takut salah bayar dan sering bertanya ke anak untuk memastikan.
- **Masalah Utama:** Setelah menekan "Bayar Tagihan", pengguna masih harus memilih tagihan lagi tanpa penjelasan; nama tagihan mirip; tidak ada petunjuk langkah berikutnya; bergantung pada anak; notifikasi terasa terlambat.
- **Tujuan:** Pengguna dapat membayar tagihan semester anak dengan cepat dan yakin benar, tanpa perlu bertanya ke orang lain.

### User Needs & Requirements
- **N1 (Should) / FR-1:** Ringkasan tagihan semester berjalan tampil di Keuangan.
- **N2 (Must) / FR-2, FR-4:** Fungsi tombol "Bayar Tagihan", penanda langkah, dan keterangan langkah berikutnya jelas.
- **N3 (Must) / FR-3, FR-4:** Setiap tagihan menampilkan jenis, semester, nominal, dan badge status.
- **N4 (Should) / FR-5:** Ringkasan konfirmasi tampil sebelum pembayaran final.
- **N5 (Could) / FR-6:** Halaman hasil menampilkan status dan informasi notifikasi.
- **UXR-1–UXR-5:** Maksimal 1 langkah pemilihan setelah "Bayar Tagihan"; target ketepatan ≥ 4/5 peserta; petunjuk ≤ 2 kalimat terbaca tanpa menggulir; ringkasan terlihat sebelum tombol bayar akhir; notifikasi tercatat sebelum batas bayar.

---

## 3. Cara Menjalankan Secara Lokal

### Opsi A: PHP Built-in Server + MySQL Lokal
1. Buat database MySQL `myumm_parent_ux`, lalu impor `database/schema.sql` dan `database/seed.sql`.
2. Salin `config.sample.php` menjadi `config.php` dan sesuaikan kredensial MySQL Anda (`config.php` tidak di-commit ke Git).
3. Jalankan server PHP:
   ```bash
   php -S 127.0.0.1:8082
   ```
4. Buka `http://127.0.0.1:8082/index.php` dan `http://127.0.0.1:8082/wireframe.php`.

### Opsi B: Docker Compose (PHP 8.2 + MySQL 8.0)
```bash
docker compose up --build
```
Buka `http://localhost:8082/index.php` dan `http://localhost:8082/wireframe.php`.

Untuk panduan deploy ke hosting PHP gratis, lihat [DEPLOY.md](DEPLOY.md).
