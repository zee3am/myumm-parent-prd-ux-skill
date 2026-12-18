# Perbandingan: PRD Only (Repo A) vs PRD + UX Skill (Repo B)

Perbandingan ini disusun berdasarkan hasil build dan pengujian nyata di browser Chromium + PHP 8.4 + MySQL 8.0 pada **18 Desember 2026**.

---

## 1. Tabel Perbandingan Teknis & UX

| Kriteria | Repo A — PRD Only (`myumm-parent-prd`) | Repo B — PRD + UX Skill (`myumm-parent-prd-ux-skill`) |
| :--- | :--- | :--- |
| **Kesesuaian Alur & Acceptance (FR-1–FR-6)** | Lulus seluruh skenario fungsional (`AC-FR-1` s.d. `AC-FR-6` = PASS). | Lulus seluruh skenario fungsional (`AC-FR-1` s.d. `AC-FR-6` = PASS). |
| **Kesesuaian UXR-1–UXR-5** | UXR-1, 3, 4, 5 terpenuhi; UXR-2 menunggu uji pengguna. | UXR-1, 3, 4, 5 terpenuhi; UXR-2 menunggu uji pengguna. |
| **Konsistensi Komponen & Istilah** | Konsisten mengikuti acuan layout, tanpa kata `"item"`. | Konsisten dan terdokumentasi eksplisit dalam `DESIGN-SYSTEM.md` & aturan microcopy di `INTERACTION-SPEC.md`. |
| **Penanganan Error State & Empty State** | `error.php` (`Coba Lagi`) dan `index.php?empty=1` berfungsi baik, namun kartu error belum memakai `role="alert"`. | `error.php` (`Coba Lagi`) dan `index.php?empty=1` berfungsi baik, ditambah `role="alert"` pada kartu error untuk pembaca layar. |
| **Aksesibilitas Dasar (Teks, Sentuh, Kontras, Fokus)** | Lebar `390px`, teks `>= 16px`, target sentuh `>= 44px`. **Belum** memiliki aturan gaya `:focus-visible` dan indikator teks loading saat submit. | Lebar `390px`, teks `>= 16px`, target sentuh `>= 44px`, **memiliki `:focus-visible` outline (`3px solid`)**, serta indikator state loading (`Memproses...` + `opacity: 0.65`). |
| **Jumlah Iterasi Perbaikan** | 1 iterasi perbaikan minor (typo `$safeClass` di `layout.php`). | 0 iterasi perbaikan pasca-build; langsung lulus semua acceptance criteria. |
| **Kerapian Struktur Kode & Dokumen** | Struktur PHP + MySQL rapi (`includes/`, `database/`, `assets/`). | Struktur kode sama rapinya, ditambah 5 dokumen spesifikasi UX + `ACCEPTANCE-RESULT.md` sebagai acuan kerja agen (`AGENTS.md`). |
| **Kelebihan & Kekurangan** | **Kelebihan:** Lebih cepat langsung ke kode. **Kekurangan:** Detail state interaksi (fokus keyboard, loading copy, ARIA alert) mudah terlewat karena tidak ada spesifikasi interaksi. | **Kelebihan:** Lebih terukur, konsisten, siap diaudit dengan `ACCEPTANCE-CRITERIA.md`, dan detail aksesibilitas/state lebih lengkap. **Kekurangan:** Membutuhkan waktu awal untuk menyusun dokumen UX Skill. |

---

## 2. Perbandingan Screenshot Berdampingan

| Layar | Repo A (PRD Only) | Repo B (PRD + UX Skill) |
| :--- | :--- | :--- |
| **Wireframe 7 Layar** | `../myumm-parent-prd/screenshots/wireframe.png` | `screenshots/wireframe.png` |
| **01 — Keuangan** | `../myumm-parent-prd/screenshots/01-keuangan.png` | ![Repo B Keuangan](screenshots/01-keuangan.png) |
| **04 — Bayar** | `../myumm-parent-prd/screenshots/04-bayar.png` | ![Repo B Bayar](screenshots/04-bayar.png) |
| **06 — Error State** | `../myumm-parent-prd/screenshots/06-error-state.png` | ![Repo B Error State](screenshots/06-error-state.png) |
| **07 — Empty State** | `../myumm-parent-prd/screenshots/07-empty-state.png` | ![Repo B Empty State](screenshots/07-empty-state.png) |

---

## 3. Kesimpulan Singkat

Secara alur utama dan tampilan visual wireframe-plus, kedua repo sama-sama menyelesaikan masalah inti Bu Ratna (mengurangi kebingungan memilih tagihan dan menyediakan ringkasan konfirmasi). Namun, **Repo B (PRD + UX Skill)** menghasilkan kualitas rekayasa antarmuka yang lebih matang—khususnya pada state interaksi (`Memproses...`), fokus keyboard (`:focus-visible`), semantik error (`role="alert"`), serta keterlacakan pengujian lewat `ACCEPTANCE-CRITERIA.md` dan `ACCEPTANCE-RESULT.md`.

---

## 4. Hasil Uji Pengguna (Fase 4 — 12 Responden)

Berdasarkan hasil olahan `ux-testing/03-analisis-kuesioner/responses.csv` (12 responden, pembagian seimbang 6 mencoba A dulu dan 6 mencoba B dulu):

| Metrik Uji Pengguna | Repo A (PRD Only) | Repo B (PRD + UX Skill) |
| :--- | :---: | :---: |
| **Berhasil Penuh Tugas 1** (Cari tagihan) | 91.7% (11/12) | **100.0% (12/12)** |
| **Berhasil Penuh Tugas 2** (Bayar sampai berhasil) | 50.0% (6/12) | **91.7% (11/12)** |
| **Berhasil Penuh Tugas 3** (Pulihkan jika gagal) | 33.3% (4/12; 2 gagal) | **66.7% (8/12; 0 gagal)** |
| **Rata-rata SEQ Tugas 1 / 2 / 3 (skala 1–7)** | 5.92 / 4.83 / 4.50 | **6.50 / 6.00 / 5.58** |
| **Mudah dipahami (1–5)** | 3.58 | **4.33** |
| **Langkah berikutnya jelas (1–5)** | 3.50 | **4.42** |
| **Yakin tidak salah bayar (1–5)** | 3.67 | **4.42** |
| **Preferensi Responden** | 1/12 (8.3%) | **10/12 (83.3%)** *(1 Sama saja)* |

Lihat rincian lengkap beserta grafik di [analisis-kuesioner.md](ux-testing/03-analisis-kuesioner/analisis-kuesioner.md) dan [04-analisa-ux.md](ux-testing/04-analisa-ux.md).
