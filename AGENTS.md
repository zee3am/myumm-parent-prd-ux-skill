# AGENTS.md — Panduan Agen AI (myUMM Parent — PRD + UX Skill)

Aturan ini wajib dipatuhi setiap kali agen AI membaca, mengubah, atau menguji kode di repositori `myumm-parent-prd-ux-skill`.

---

## 1. Struktur Proyek

- `index.php`, `pilih.php`, `ringkasan.php`, `bayar.php`, `berhasil.php`, `error.php`, `wireframe.php` — 7 layar aplikasi + halaman grid wireframe.
- `includes/` — `db.php` (PDO MySQL), `helpers.php` (CSRF, escaping, validasi, format), `layout.php` (frame ponsel 390px, header, step indicator, badge).
- `database/` — `schema.sql` dan `seed.sql`.
- `assets/` — `css/style.css` dan `js/app.js`.
- `ux-testing/` — paket instrumen pengujian UX.

## 2. Aturan Wajib Sebelum Mengubah UI

1. **Baca dokumen spesifikasi terlebih dahulu:** `UX-SPEC.md`, `DESIGN-SYSTEM.md`, dan `INTERACTION-SPEC.md` sebelum membuat atau mengubah tampilan, warna, tipografi, atau microcopy.
2. **Konvensi kode PHP:**
   - Gunakan `declare(strict_types=1);` dan PDO prepared statements.
   - Seluruh output dinamis wajib di-escape dengan `e(...)` (`htmlspecialchars`).
   - Seluruh form `POST` wajib memverifikasi token CSRF via `verify_csrf(...)`.
3. **Verifikasi sebelum menandai selesai:**
   - Jalankan seluruh skenario di `ACCEPTANCE-CRITERIA.md` pada browser dan perbarui `ACCEPTANCE-RESULT.md` sesuai hasil uji nyata.

## 3. Larangan Keras

- **Dilarang** memakai data mahasiswa nyata, logo, atau aset resmi kampus. Seluruh data harus bertanda contoh/simulasi.
- **Dilarang** menulis atau meng-commit kredensial, password, token, atau `config.php` ke repositori. Gunakan `config.sample.php` dan pastikan `config.php` ada di `.gitignore`.
- **Dilarang** menambah fitur atau menu di luar cakupan PRD (alur pembayaran tagihan di menu Keuangan).
- **Dilarang** menggunakan kata **"item"** pada teks antarmuka untuk pengguna.
