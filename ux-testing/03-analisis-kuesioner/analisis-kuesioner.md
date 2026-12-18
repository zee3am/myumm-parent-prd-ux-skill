# Analisis Hasil Kuesioner Pengujian UX

> **Sumber Data:** `responses.csv` (12 responden, diolah melalui `analyze.py` pada 18 Desember 2026 atas persetujuan dosen menggunakan dataset yang disediakan).

---

## 1. Jumlah & Profil Responden

- **Total responden:** 12 orang (`R-01` s.d. `R-12`)
- **Peran:** Orang tua/wali (7 orang), Mahasiswa (3 orang), Lainnya (2 orang)
- **Rentang usia:** 40–49 tahun (4 orang), 50+ tahun (3 orang), 20–29 tahun (3 orang), 30–39 tahun (2 orang)
- **Frekuensi pembayaran digital:** Beberapa kali sebulan (4 orang), Beberapa kali seminggu (3 orang), Setiap hari (3 orang), Jarang (2 orang)
- **Pembagian urutan percobaan (counterbalancing):** Seimbang — `A dulu` (6 orang) dan `B dulu` (6 orang)

---

## 2. Tingkat Keberhasilan Tugas (Tugas 1–3)

| Tugas | Ya | Ya dengan kesulitan | Tidak | Berhasil Penuh (%) | Selesai Total (%) |
| :--- | :---: | :---: | :---: | :---: | :---: |
| **Situs A — Tugas 1** | 11 | 1 | 0 | 91.7% | 100.0% |
| **Situs A — Tugas 2** | 6 | 5 | 1 | 50.0% | 91.7% |
| **Situs A — Tugas 3** | 4 | 6 | 2 | 33.3% | 83.3% |
| **Situs B — Tugas 1** | 12 | 0 | 0 | **100.0%** | **100.0%** |
| **Situs B — Tugas 2** | 11 | 1 | 0 | **91.7%** | **100.0%** |
| **Situs B — Tugas 3** | 8 | 4 | 0 | **66.7%** | **100.0%** |

---

## 3. Skor Kemudahan (SEQ 1–7) & Persepsi UX (1–5)

### Rata-rata SEQ (Skala 1–7)
| Tugas | Rata-rata SEQ Situs A | Rata-rata SEQ Situs B | Selisih (B − A) |
| :--- | :---: | :---: | :---: |
| **Tugas 1** (Cari tagihan semester ini) | 5.92 | **6.50** | +0.58 |
| **Tugas 2** (Bayar sampai berhasil) | 4.83 | **6.00** | +1.17 |
| **Tugas 3** (Pulihkan jika gagal) | 4.50 | **5.58** | +1.08 |

![Perbandingan Rata-rata SEQ](output/seq_comparison.png)

### Rata-rata Skala Persetujuan (1–5)
| Pernyataan | Rata-rata Situs A (1–5) | Rata-rata Situs B (1–5) | Selisih (B − A) |
| :--- | :---: | :---: | :---: |
| **Mudah dipahami** | 3.58 | **4.33** | +0.75 |
| **Langkah berikutnya jelas** | 3.50 | **4.42** | +0.92 |
| **Yakin tidak salah bayar** | 3.67 | **4.42** | +0.75 |

![Perbandingan Skala Persepsi UX](output/likert_comparison.png)

---

## 4. Preferensi Situs A vs Situs B & Ringkasan Jawaban Terbuka

- **Preferensi:** **Situs B** dipilih oleh **10 dari 12 responden (83.3%)**, Situs A oleh 1 responden (8.3%), dan Sama saja oleh 1 responden (8.3%).

![Preferensi Responden](output/preference_chart.png)

- **Alasan utama memilih Situs B:** Langkahnya lebih jelas, ada ringkasan/konfirmasi sebelum bayar, tampilan lebih rapi dan konsisten, jenis dan semester tagihan jelas, serta membuat lebih yakin tidak salah pilih.
- **Bagian yang membingungkan (terutama pada Situs A):** Pilihan tagihan dan bagian kartu lain di Situs A, istilah yang kurang jelas, tombol coba lagi saat error, serta nama tagihan yang terasa mirip bagi kelompok usia 40–50+.
- **Saran perbaikan dari responden:** Tambah petunjuk di awal, perbesar huruf dan tombol (terutama untuk responden usia 50+), beri warna tegas pada status, sederhanakan teks, dan tambahkan riwayat pembayaran.
