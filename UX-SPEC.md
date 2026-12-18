# UX Specification — myUMM Parent (Alur Pembayaran Tagihan)

> **Catatan:** Ini adalah spesifikasi UX untuk prototype tugas kuliah (bukan aplikasi resmi kampus). Seluruh data mahasiswa, nominal, dan transaksi bersifat contoh/simulasi.

---

## 1. Persona Pengguna

- **Nama (samaran):** Bu Ratna
- **Usia:** ± 45 tahun
- **Peran:** Orang tua / wali mahasiswa
- **Perangkat:** Ponsel (mobile-first, lebar 390 px)
- **Kemampuan teknologi:** Menengah
- **Karakteristik & Kekhawatiran:**
  - Takut salah memilih tagihan atau salah transfer karena istilah yang mirip.
  - Sering bertanya kepada anaknya untuk memastikan apakah tagihan yang akan dibayar sudah benar.
  - Membutuhkan petunjuk langkah yang jelas dan ringkas dalam bahasa Indonesia sehari-hari.

---

## 2. User Needs & Prioritas

| ID | Kebutuhan Pengguna | Prioritas |
| :--- | :--- | :---: |
| **N1** | Melihat ringkasan tagihan semester berjalan sendiri tanpa bertanya ke anak. | Should |
| **N2** | Kejelasan fungsi tombol "Bayar Tagihan" dan langkah berikutnya tanpa harus memilih ulang. | Must |
| **N3** | Mudah membedakan tagihan (jenis, semester, nominal, status). | Must |
| **N4** | Yakin tagihan sudah benar sebelum membayar (ringkasan konfirmasi). | Should |
| **N5** | Mendapat informasi status pembayaran secara jelas. | Could |

---

## 3. UX Requirements (Terukur)

- **UXR-1:** Maksimal 1 langkah pemilihan setelah menekan "Bayar Tagihan".
- **UXR-2:** ≥ 4 dari 5 peserta uji memilih tagihan yang benar pada percobaan pertama.
- **UXR-3:** Petunjuk menggunakan bahasa sederhana, maksimal 2 kalimat per langkah, terbaca tanpa menggulir.
- **UXR-4:** Pengguna dapat memverifikasi tagihan sendiri; ringkasan terlihat jelas sebelum tombol bayar akhir.
- **UXR-5:** Notifikasi/status pembayaran diterima sebelum batas waktu pembayaran.

---

## 4. User Journey Ringkas

| Tahap | Kondisi / Aktivitas Bu Ratna | Emosi & Tantangan | Solusi Desain |
| :--- | :--- | :--- | :--- |
| **Before** | Membuka menu Keuangan di ponsel untuk mengecek tagihan semester anak. | Ragu apakah tagihan sudah jatuh tempo atau sudah dibayar. | Kartu ringkasan semester berjalan menampilkan nama, semester, nominal, batas bayar, dan badge status **Belum dibayar**. |
| **During** | Menekan **Bayar Tagihan** → melihat tagihan utama langsung disorot → memeriksa **Ringkasan Konfirmasi** → **Bayar**. | Takut salah pilih tagihan dan bingung langkah berikutnya. | Penanda **Langkah 1–3 dari 3**, petunjuk ≤ 2 kalimat, kartu utama dibedakan tegas dari tagihan lain, kalimat konfirmasi eksplisit. |
| **Moment of Truth** | Membaca *"Anda akan membayar: [nama], [semester], [nominal]"* sebelum membayar. | Titik penentu keyakinan tanpa bertanya ke anak. | Tautan **"Bukan tagihan ini? Pilih tagihan lain"** tersedia tepat di bawah tombol **Lanjut**. |
| **After** | Melihat layar **Pembayaran Berhasil** dan kembali ke **Keuangan**. | Ingin kepastian pembayaran tercatat. | Badge **Lunas** (hijau), nomor referensi contoh, info notifikasi terkirim, dan status di Keuangan langsung berubah menjadi **Lunas**. |

---

## 5. User Flow

```text
START
  └─▶ Keuangan (index.php)
        ├─ [Simulasi Kosong] ─▶ Empty State (index.php?empty=1) ─▶ Kembali ─▶ Keuangan
        └─ tekan "Bayar Tagihan"
              └─▶ Pilih Tagihan — Langkah 1 dari 3 (pilih.php)
                    │  (tagihan utama langsung tampil + petunjuk)
                    ▼
              [Tagihan sudah benar?]
                ├─ Ya ─▶ Ringkasan Konfirmasi — Langkah 2 dari 3 (ringkasan.php)
                │          ├─ "Bukan tagihan ini? Pilih tagihan lain" ─▶ kembali ke Pilih Tagihan
                │          └─ "Lanjut" ─▶ Bayar — Langkah 3 dari 3 (bayar.php)
                │                            ├─ "Konfirmasi & Bayar" ─▶ Pembayaran Berhasil (berhasil.php) ─▶ Keuangan (Lunas)
                │                            └─ "Simulasi Error" ─▶ Error State (error.php) ─▶ "Coba Lagi" ─▶ Bayar
                └─ Tidak ─▶ pilih dari "Tagihan lainnya" ─▶ kembali ke Ringkasan Konfirmasi
```

---

## 6. Prinsip UX (Heuristik Nielsen) & Alasannya

1. **Visibility of System Status:** Penanda **Langkah 1/2/3 dari 3** dan badge status berwarna (**Belum dibayar**, **Lunas**, **Gagal**) membuat pengguna paruh baya selalu tahu posisi langkah dan status tagihan.
2. **Match Between System and the Real World:** Menghindari istilah teknis/asing seperti *"item"* dan menggantinya dengan *"tagihan"*, serta memakai kalimat konfirmasi alami (*"Anda akan membayar: ..."*).
3. **Error Prevention:** Memisahkan tagihan utama semester berjalan dari daftar tagihan lainnya, plus halaman **Ringkasan Konfirmasi** sebelum layar **Bayar** untuk mencegah salah bayar.
4. **Help Users Recognize, Diagnose, and Recover from Errors:** Pada **Error State**, pesan menjelaskan dengan tenang bahwa koneksi simulasi terputus, status tagihan tidak berubah, dan menyediakan tombol tunggal **Coba Lagi**.
5. **Aesthetic and Minimalist Design:** Satu warna aksen biru untuk aksi utama, satu CTA utama per layar, dan maksimal 2 kalimat petunjuk agar tidak membebani kognitif pengguna.
