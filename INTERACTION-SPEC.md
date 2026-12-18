# Interaction Specification — myUMM Parent

---

## 1. Perilaku Interaksi & Transisi Antarlayar

| Layar | Aksi Pengguna | Transisi / Respons Sistem |
| :--- | :--- | :--- |
| **1. Keuangan (`index.php`)** | Klik **Bayar Tagihan** | Navigasi ke `pilih.php`. |
| **1. Keuangan (`index.php`)** | Klik **Simulasi Kosong** | Navigasi ke `index.php?empty=1` (Empty State). |
| **2. Pilih Tagihan (`pilih.php`)** | Klik **Lanjut ke Ringkasan** atau **Pilih Tagihan Ini** | Form `POST` tervalidasi CSRF menyimpan `selected_bill_id` ke PHP session dan mengarahkan ke `ringkasan.php`. |
| **2. Pilih Tagihan (`pilih.php`)** | Klik tombol kembali (`←`) | Kembali ke `index.php`. |
| **3. Ringkasan Konfirmasi (`ringkasan.php`)** | Klik **Lanjut** | Navigasi ke `bayar.php`. |
| **3. Ringkasan Konfirmasi (`ringkasan.php`)** | Klik **Bukan tagihan ini? Pilih tagihan lain** atau (`←`) | Kembali ke `pilih.php` untuk memilih ulang (maksimal 1 langkah pemilihan). |
| **4. Bayar (`bayar.php`)** | Klik **Konfirmasi & Bayar** | Form `POST` tervalidasi CSRF memperbarui `bills.status = 'lunas'` di MySQL, mencatat `payments` & `notifications`, lalu mengarahkan ke `berhasil.php`. |
| **4. Bayar (`bayar.php`)** | Klik **Simulasi Error** | Form `POST` mencatat `payments.status = 'gagal'` tanpa mengubah `bills.status`, lalu mengarahkan ke `error.php`. |
| **5. Pembayaran Berhasil (`berhasil.php`)** | Klik **Kembali ke Keuangan** | Kembali ke `index.php` yang menampilkan status terbaru **Lunas** dari database. |
| **6. Error State (`error.php`)** | Klik **Coba Lagi** atau (`←`) | Kembali ke `bayar.php` dengan tagihan yang sama masih terpilih di session. |
| **7. Empty State (`index.php?empty=1`)** | Klik **Kembali** atau (`←`) | Kembali ke `index.php` normal. |

---

## 2. State Komponen Interaktif

- **Default:** Kontras penuh, border dan warna sesuai `DESIGN-SYSTEM.md`.
- **Hover:** Tombol utama menggelap (`#1e40af`); tombol sekunder/tautan mendapat latar biru lembut (`#eff6ff`).
- **Focus (`:focus-visible`):** Outline tegas `3px solid #1d4ed8` dengan `outline-offset: 2px` agar pengguna keyboard/pembaca layar melihat fokus dengan jelas.
- **Loading / Submitting (`aria-busy="true"`):** Saat form `POST` dikirim, tombol submit dinonaktifkan sementara (`disabled` + teks *"Memproses..."*) untuk mencegah klik ganda oleh pengguna.
- **Disabled:** Opacity `0.6`, kursor `not-allowed`, tidak dapat diklik ulang.
- **Error:** Ditampilkan pada kartu ber-border merah (`#ef4444`) dengan `role="alert"` serta penjelasan bahwa tagihan tidak berubah.

---

## 3. Penanganan Error & Empty State

- **Error State (`error.php`):** Menjelaskan penyebab secara sederhana (*"Koneksi simulasi terputus saat memproses pembayaran."*), menegaskan bahwa status tagihan tidak berubah dan tetap belum dibayar, serta hanya menyediakan satu tombol utama **Coba Lagi**.
- **Empty State (`index.php?empty=1`):** Menampilkan kartu netral *"Tidak ada tagihan yang perlu dibayar"* dengan keterangan singkat dan tombol **Kembali**.

---

## 4. Aturan Microcopy

- Gunakan Bahasa Indonesia sederhana dan sopan.
- **Dilarang** menggunakan kata **"item"** pada seluruh teks antarmuka (gunakan *"tagihan"*).
- Petunjuk pada setiap layar maksimal **2 kalimat** dan langsung terbaca tanpa menggulir.
- Gunakan kalimat konfirmasi langsung di layar 3: *"Anda akan membayar: [nama tagihan], [semester], [nominal]"*.
