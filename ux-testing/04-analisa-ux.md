# Analisa UX Berdasarkan Hasil Pengujian

> **Sumber Data:** Hasil olahan 12 responden pada `03-analisis-kuesioner/responses.csv` (`output/summary.md`).

---

## 1. Ringkasan Ketercapaian UX Requirements (UXR-1 – UXR-5)

| Kode | Target Terukur | Hasil Nyata Uji Pengguna | Status |
| :--- | :--- | :--- | :---: |
| **UXR-1** | Maksimal 1 langkah pemilihan setelah "Bayar Tagihan" | Terpenuhi; Tugas 2 pada Situs B selesai 100% (11 Ya, 1 Ya dengan kesulitan) dengan rata-rata SEQ **6.00/7**. | **Tercapai** |
| **UXR-2** | ≥ 4 dari 5 peserta uji (≥ 80%) memilih tagihan benar pada percobaan pertama | Pada Situs B, Tugas 1 berhasil penuh **100% (12/12)** dan Tugas 2 berhasil penuh **91.7% (11/12)** tanpa ada yang gagal (`0` Tidak). | **Tercapai** |
| **UXR-3** | Petunjuk bahasa sederhana, ≤ 2 kalimat, terbaca tanpa menggulir | Skor *Mudah dipahami* Situs B = **4.33/5** dan *Langkah berikutnya jelas* = **4.42/5** (naik +0.92 dari Situs A). | **Tercapai** |
| **UXR-4** | Pengguna dapat memverifikasi tagihan sendiri sebelum bayar | Skor *Yakin tidak salah bayar* Situs B = **4.42/5**; responden menyebut ringkasan konfirmasi membuat mereka yakin. | **Tercapai** |
| **UXR-5** | Notifikasi/status diterima sebelum batas waktu pembayaran | Status `Lunas` dan notifikasi tersimpan langsung di sistem pada layar Pembayaran Berhasil. | **Tercapai** |

---

## 2. Daftar Temuan Usability

| No | Temuan Usability | Tingkat Keparahan | Bukti dari Data Kuesioner | Rekomendasi Perbaikan | Kaitan UXR |
| :-: | :--- | :---: | :--- | :--- | :---: |
| 1 | **Pemulihan error (Tugas 3) masih menantang bagi pengguna senior (50+)** | **Medium** | Pada Situs B Tugas 3, 4 dari 12 responden (`R-02`, `R-06`, `R-08`, `R-12`, mayoritas usia 40–50+) memilih *"Ya dengan kesulitan"* (SEQ 5.58/7), sedangkan di Situs A ada 2 yang gagal (`Tidak`). | Perjelas pesan pada Error State dengan penegasan visual bahwa dana tidak terpotong dan perbesar tombol **Coba Lagi**. | UXR-3 |
| 2 | **Kebingungan memilih tagihan & istilah mirip di Situs A** | **High** | Pada Situs A Tugas 2, hanya 50% (6/12) yang berhasil penuh; 5 kesulitan dan 1 gagal (`R-08`). Keluhan: *"Pilihan tagihan di Situs A"*, *"Istilah di Situs A"*, *"Nama tagihan mirip"*. | Pertahankan pendekatan Situs B yang memisahkan *Tagihan Utama Semester Ini* dan memberi penanda langkah eksplisit. | UXR-2, UXR-3 |
| 3 | **Kebutuhan keterbacaan huruf & tombol lebih besar untuk usia 50+** | **Low–Med** | Saran responden usia 50+ (`R-02`, `R-12`): *"Huruf lebih besar"*, *"Tombol lebih besar"*. | Tingkatkan ukuran teks isi dari `16px` ke `17px`–`18px` dan tinggi tombol utama ke `52px` untuk pengguna lansia. | UXR-3 |
| 4 | **Permintaan akses cepat ke riwayat pembayaran** | **Low** | Saran responden (`R-04`): *"Tambah riwayat pembayaran"*, serta *"Tambah petunjuk di awal"* (`R-01`). | Tambahkan ringkasan singkat tagihan lunas semester lalu di bagian bawah Keuangan (tanpa mengganggu CTA utama). | UXR-1 |

---

## 3. Kesimpulan & Rekomendasi Prioritas

1. **Situs B (PRD + UX Skill) unggul konsisten di seluruh metrik:** Preferensi **10/12 (83.3%)**, tingkat selesai total **100%** di ketiga tugas, SEQ lebih tinggi di semua tugas (+0.58 s.d. +1.17), serta skor kejelasan langkah dan keyakinan tidak salah bayar **4.42/5**.
2. **Fokus perbaikan berikutnya (Prioritas 1):** Memperjelas pemulihan error (Tugas 3) dan memperbesar tipografi/tombol untuk segmen usia 50+ yang jarang menggunakan pembayaran digital.
