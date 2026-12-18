# Design System — myUMM Parent

Gaya visual: **Wireframe-plus** — palet netral berstruktur rapi dengan satu warna aksen biru, badge status berwarna, dan keterbacaan tinggi untuk pengguna ponsel usia ± 45 tahun.

---

## 1. Design Tokens

### Warna
| Token | Nilai | Penggunaan | Rasio Kontras |
| :--- | :--- | :--- | :--- |
| `--bg-page` | `#eef2f6` | Latar desktop di luar frame ponsel | — |
| `--bg-phone` | `#f8fafc` | Latar utama layar ponsel | — |
| `--bg-card` | `#ffffff` | Latar kartu utama & header | — |
| `--bg-card-muted` | `#f1f5f9` | Latar kartu sekunder / empty state | — |
| `--text-primary` | `#0f172a` | Judul & nominal utama (pada `#ffffff`) | ~17.8:1 (AAA) |
| `--text-secondary` | `#334155` | Teks isi & petunjuk (pada `#ffffff` / `#f8fafc`) | ~9.5:1 (AAA) |
| `--text-muted` | `#475569` | Label baris & kicker (pada `#ffffff`) | ~7.0:1 (AAA) |
| `--accent-blue` | `#1d4ed8` | Tombol utama, border kartu utama, fokus | ~6.7:1 dengan `#ffffff` (AA+) |
| `--accent-blue-hover` | `#1e40af` | Hover tombol utama | ~8.6:1 dengan `#ffffff` (AAA) |
| `--accent-blue-soft` | `#eff6ff` | Latar kotak konfirmasi & hover sekunder | — |
| `--status-unpaid-bg` / `text` | `#ffedd5` / `#9a3412` | Badge **Belum dibayar** (oranye) | ~7.1:1 (AAA) |
| `--status-paid-bg` / `text` | `#dcfce7` / `#166534` | Badge **Lunas** (hijau) | ~6.8:1 (AA+) |
| `--status-error-bg` / `text` | `#fee2e2` / `#991b1b` | Badge **Gagal** (merah) | ~7.5:1 (AAA) |

### Tipografi
- **Font family:** `'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif`
- **Teks isi dasar:** `16px` (`line-height: 1.5`) — **wajib ≥ 16 px** untuk semua isi dan tombol.
- **Judul layar (`h1`):** `18px`, weight `700`.
- **Judul kartu (`h2`):** `18px`, weight `700`.
- **Nominal utama:** `24px`, weight `800`.
- **Kicker / Badge / Label sekunder:** `14px`–`15px`, weight `600`–`700`.

### Spacing, Layout & Radius
- **Lebar frame ponsel:** `390px` (mobile-first; di desktop tampil sebagai frame ponsel di tengah).
- **Padding layar:** `16px`, gap antar elemen `16px`.
- **Padding kartu:** `16px`, radius `14px`.
- **Radius tombol:** `12px`, radius badge `999px` (pill).
- **Area sentuh minimum:** Semua tombol dan tautan interaktif wajib memiliki tinggi minimal `44px` (`min-height: 48px` untuk CTA utama, `44px` untuk tombol kembali/tautan).

---

## 2. Komponen Utama

1. **App Header + Tombol Kembali:** Menampilkan konteks `myUMM Parent (Simulasi)`, judul layar, dan tombol kembali `44x44 px` bila bukan layar awal.
2. **Banner Simulasi:** Pita netral di bagian paling atas frame: *"Data Contoh • Prototype Tugas Kuliah (Bukan Aplikasi Resmi)"*.
3. **Penanda Langkah (`StepIndicator`):** Kotak putih berisi teks *"Langkah X dari 3"* dan 3 bar progres horizontal.
4. **Kartu Tagihan (`Card`):**
   - `card--highlighted`: border biru `2px` untuk tagihan utama yang perlu perhatian.
   - `card--muted`: latar abu-abu lembut untuk tagihan lainnya / empty state.
   - `card--success` / `card--error`: border hijau/merah untuk hasil akhir transaksi.
5. **Badge Status (`StatusBadge`):** Pill berwarna kontras tinggi: oranye **Belum dibayar**, hijau **Lunas**, merah **Gagal**.
6. **Tombol (`Button`):**
   - `btn-primary`: satu CTA utama per layar (biru penuh, `min-height: 48px`).
   - `btn-secondary`: aksi alternatif pada kartu sekunder (border biru).
   - `btn-link`: tautan pengaman (*"Bukan tagihan ini? Pilih tagihan lain"*), `min-height: 44px`.
   - `btn-sim-trigger`: tombol kecil pemicu demo (`Simulasi Error` / `Simulasi Kosong`), `min-height: 44px`.
