# Acceptance Test Result — Repo B (PRD + UX Skill)

Hasil pengujian otomatis seluruh kriteria pada [ACCEPTANCE-CRITERIA.md](ACCEPTANCE-CRITERIA.md) menggunakan PHP built-in server (`127.0.0.1:8082`), MySQL 8.0.30 (`myumm_parent_ux`), dan browser Chromium headless pada **18 Desember 2026**.

---

## 1. Hasil Kriteria Fungsional & State

| Kode Kriteria | Skenario Uji | Hasil | Bukti Pengamatan |
| :--- | :--- | :---: | :--- |
| **AC-FR-1** | Layar `index.php` menampilkan ringkasan tagihan semester berjalan + tombol **Bayar Tagihan** | **Lulus** | Menampilkan *SPP / UKT Semester Ganjil*, `Rp 4.500.000`, badge **Belum dibayar**, batas bayar `30 September 2026`. |
| **AC-FR-2** | Klik **Bayar Tagihan** membuka `pilih.php` dengan tagihan utama langsung disorot + petunjuk | **Lulus** | Kartu *Tagihan Utama Semester Ini* berada di atas dengan border biru dan petunjuk 2 kalimat. |
| **AC-FR-3** | Setiap tagihan menampilkan jenis, semester, nominal, dan badge status | **Lulus** | Tagihan utama & bagian *Tagihan lainnya* (*Biaya Praktikum Laboratorium*, *SPP / UKT Semester Genap*) lengkap dengan badge berwarna. |
| **AC-FR-4** | Penanda langkah berubah berurutan di tiap halaman alur | **Lulus** | `Langkah 1 dari 3` (`pilih.php`) → `Langkah 2 dari 3` (`ringkasan.php`) → `Langkah 3 dari 3` (`bayar.php`). |
| **AC-FR-5** | Ringkasan konfirmasi tampil & tautan ganti tagihan kembali ke `pilih.php` | **Lulus** | Kalimat *"Anda akan membayar: SPP / UKT Semester Ganjil, Semester Ganjil 2026/2027, Rp 4.500.000"* tampil dan tautan kembali ke Langkah 1. |
| **AC-FR-6** | Klik **Konfirmasi & Bayar** mengubah status DB menjadi `lunas` & menampilkan notifikasi | **Lulus** | `berhasil.php` menampilkan badge **Lunas** dan info notifikasi; `index.php` menampilkan status **Lunas**. |
| **AC-ERROR** | Klik **Simulasi Error** membuka `error.php` & **Coba Lagi** kembali ke `bayar.php` | **Lulus** | Kartu error (`role="alert"`) menyatakan tagihan tidak berubah; **Coba Lagi** kembali ke Langkah 3 dari 3. |
| **AC-EMPTY** | Mode `index.php?empty=1` menampilkan Empty State & tombol **Kembali** | **Lulus** | Tampil teks *"Tidak ada tagihan yang perlu dibayar"* dan tombol **Kembali** ke `index.php`. |

---

## 2. Hasil UX Requirements & Wireframe Checklist

- **UXR-1 (Maks. 1 langkah pilih setelah Bayar Tagihan):** Lulus (`index.php` → `pilih.php` → `ringkasan.php`).
- **UXR-2 (Ketepatan pilih ≥ 4/5 peserta):** Menunggu uji pengguna pada Fase 4.
- **UXR-3 (Petunjuk ≤ 2 kalimat, tanpa kata "item", terbaca di 390px):** Lulus (pemeriksaan regex `\bitem\b` pada seluruh layar = 0 temuan).
- **UXR-4 (Ringkasan terlihat sebelum tombol bayar akhir):** Lulus.
- **UXR-5 (Notifikasi tercatat bersamaan dengan pembayaran sukses):** Lulus (tersimpan ke tabel `notifications`).
- **Aksesibilitas dasar:** Lebar frame `390 px`, font dasar `16 px`, seluruh kontrol `>= 44 px`, aturan `:focus-visible` aktif (`true`), dan `role="alert"` aktif pada Error State (`true`).
