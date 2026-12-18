# Build Notes — Repo B (PRD + UX Skill)

Catatan jujur proses pengerjaan Repo B (`myumm-parent-prd-ux-skill`) yang diawali dengan penulisan 5 dokumen UX Skill sebelum implementasi kode.

- **Tanggal pengerjaan:** 18 Desember 2026
- **Waktu kasar pengerjaan:** ~12 menit (17:45 – 17:57 WIB)
- **Jumlah iterasi/perbaikan:** 0 iterasi perbaikan kode pasca-build (seluruh kriteria acceptance langsung lulus pada percobaan pertama karena spesifikasi interaksi, CSS token, dan state sudah didefinisikan terlebih dahulu di `DESIGN-SYSTEM.md` & `INTERACTION-SPEC.md`).
- **Masalah yang muncul saat build:**
  - Tidak ada error PHP/JS atau kegagalan acceptance pada saat build. Penyesuaian tambahan hanya pada pemisahan nama database (`myumm_parent_ux`) agar pengujian lokal tidak bertabrakan dengan Repo A (`myumm_parent_prd`).
- **Perbedaan nyata dibanding build tanpa UX Skill (Repo A):**
  - Penulisan `DESIGN-SYSTEM.md` dan `INTERACTION-SPEC.md` sejak awal memastikan detail aksesibilitas yang sering terlewat (outline `:focus-visible`, teks tombol loading `"Memproses..."` + `aria-busy`, dan `role="alert"` pada Error State) langsung terimplementasi tanpa perlu revisi ulang.
