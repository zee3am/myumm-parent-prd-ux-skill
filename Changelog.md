# Changelog

Format mengikuti [Keep a Changelog](https://keepachangelog.com/id/1.0.0/).

## [1.0.0] - 2026-12-18

### Added
- Dokumen UX Skill sebelum implementasi: `UX-SPEC.md`, `DESIGN-SYSTEM.md`, `INTERACTION-SPEC.md`, `ACCEPTANCE-CRITERIA.md`, dan `AGENTS.md`.
- Aplikasi PHP 8 native + MySQL (PDO prepared statements) untuk alur pembayaran tagihan **myUMM Parent (PRD + UX Skill)**.
- Peningkatan state interaksi sesuai spesifikasi: fokus keyboard `:focus-visible`, state loading/disabled saat submit (`Memproses...`), dan atribut `role="alert"` pada Error State.
- Hasil uji penerimaan (`ACCEPTANCE-RESULT.md`), catatan build (`BUILD-NOTES-B.md`), perbandingan nyata dengan Repo A (`COMPARISON.md`), serta screenshot di `screenshots/`.
- Paket pengujian UX (`ux-testing/`): kuesioner, panduan bukti penyebaran, skrip analisis `analyze.py`, analisis 12 responden (`analisis-kuesioner.md` + grafik di `output/`), dan analisa UX (`04-analisa-ux.md`), serta pembaruan bagian hasil uji pengguna di `COMPARISON.md`.
- Link website: https://myumm-parent-prd-ux-skill-85t4.vercel.app/ (Vercel + Supabase PostgreSQL).
