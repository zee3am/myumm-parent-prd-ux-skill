# Acceptance Criteria — myUMM Parent

Dokumen ini menjadi tolok ukur verifikasi fungsional (FR-1–FR-6), kebutuhan UX terukur (UXR-1–UXR-5), dan Wireframe Checklist di browser.

---

## 1. Kriteria Functional Requirements (Given / When / Then)

- **AC-FR-1 (Keuangan):**
  - *Given* pengguna membuka `index.php` dan tagihan utama berstatus `belum_dibayar`,
  - *When* halaman selesai dimuat,
  - *Then* tampil ringkasan tagihan semester berjalan (nama tagihan, semester, nominal, batas bayar, badge **Belum dibayar**) dan tombol **Bayar Tagihan**.

- **AC-FR-2 (Arah Tombol Bayar Tagihan):**
  - *Given* pengguna berada di `index.php`,
  - *When* pengguna menekan **Bayar Tagihan**,
  - *Then* pengguna diarahkan ke `pilih.php` yang langsung menyorot tagihan utama semester ini beserta alasan/petunjuk langkah berikutnya.

- **AC-FR-3 (Kelengkapan Info Tagihan):**
  - *Given* pengguna berada di `pilih.php`,
  - *When* pengguna melihat kartu tagihan utama dan bagian **Tagihan lainnya**,
  - *Then* setiap tagihan menampilkan jenis, semester, nominal, dan badge status (**Belum dibayar** oranye atau **Lunas** hijau).

- **AC-FR-4 (Penanda Langkah):**
  - *Given* pengguna menjalani alur `pilih.php` → `ringkasan.php` → `bayar.php`,
  - *When* setiap halaman dimuat,
  - *Then* penanda langkah berubah berurutan (**Langkah 1 dari 3**, **Langkah 2 dari 3**, **Langkah 3 dari 3**) dengan keterangan singkat.

- **AC-FR-5 (Ringkasan Konfirmasi & Ganti Tagihan):**
  - *Given* pengguna memilih tagihan di `pilih.php`,
  - *When* pengguna tiba di `ringkasan.php`,
  - *Then* tampil teks *"Anda akan membayar: [nama tagihan], [semester], [nominal]"*, tombol **Lanjut**, dan tautan **Bukan tagihan ini? Pilih tagihan lain** yang kembali ke `pilih.php`.

- **AC-FR-6 (Status Pembayaran & Notifikasi):**
  - *Given* pengguna menekan **Konfirmasi & Bayar** di `bayar.php`,
  - *When* proses simulasi selesai,
  - *Then* pengguna melihat `berhasil.php` dengan badge **Lunas**, ringkasan transaksi, informasi notifikasi status terkirim, dan saat kembali ke `index.php` status tagihan di database berubah menjadi **Lunas**.

- **AC-ERROR (Error State):**
  - *Given* pengguna menekan **Simulasi Error** di `bayar.php`,
  - *When* `error.php` tampil,
  - *Then* tampil pesan kegagalan yang jelas, keterangan bahwa status tagihan tidak berubah, dan tombol **Coba Lagi** yang kembali ke `bayar.php`.

- **AC-EMPTY (Empty State):**
  - *Given* pengguna mengaktifkan mode kosong (`index.php?empty=1`),
  - *When* halaman dimuat,
  - *Then* tampil teks **"Tidak ada tagihan yang perlu dibayar"** dan tombol **Kembali**.

---

## 2. Kriteria UX Requirements (UXR-1 – UXR-5)

- **AC-UXR-1:** Dari `index.php`, pengguna hanya melewati maksimal 1 layar pemilihan (`pilih.php`) sebelum `ringkasan.php`.
- **AC-UXR-2:** Tagihan utama semester ini dibedakan secara visual (border aksen biru, posisi teratas) untuk mendukung ketepatan pilih ≥ 4/5 peserta uji.
- **AC-UXR-3:** Petunjuk di tiap langkah maksimal 2 kalimat, tanpa kata `"item"`, dan terbaca di layar `390px` tanpa menggulir.
- **AC-UXR-4:** Ringkasan tagihan terlihat jelas sebelum tombol **Konfirmasi & Bayar**.
- **AC-UXR-5:** Pencatatan `notifications` tersimpan bersamaan dengan pembayaran sukses sehingga status langsung tersedia sebelum batas waktu pembayaran.

---

## 3. Wireframe Checklist (Wajib Lulus di Semua Layar)

- [ ] **Navigation:** Header konsisten dan tombol kembali (`44x44 px`) tersedia pada layar sekunder.
- [ ] **Hierarchy:** Judul layar, subjudul/kicker, nominal, dan isi terbedakan jelas.
- [ ] **CTA:** Satu tombol aksi utama yang menonjol per layar (`min-height >= 48 px`).
- [ ] **Content:** Informasi tagihan lengkap (jenis, semester, nominal, batas bayar, status) dan bertanda data contoh.
- [ ] **Feedback:** Penanda langkah (`Langkah X dari 3`) dan badge status berwarna tampil jelas.
- [ ] **Error state:** Layar `error.php` jelas dan dapat dicoba ulang (`Coba Lagi`).
- [ ] **Empty state:** Layar `index.php?empty=1` jelas dan dapat kembali (`Kembali`).
- [ ] **Aksesibilitas dasar:** Lebar frame `390px`, teks isi `>= 16px`, target sentuh `>= 44px`, fokus keyboard terlihat (`:focus-visible`).
