"""
Skrip Analisis Kuesioner Pengujian UX — myUMM Parent
Membaca responses.csv, menghitung metrik kuantitatif, merangkum jawaban terbuka,
dan menyimpan tabel ringkasan serta grafik ke folder output/.

Cara pakai:
  python analyze.py                # membaca responses.csv
  python analyze.py <nama_file>    # membaca file CSV tertentu
"""

import os
import sys
import pandas as pd
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt


def df_to_md(df_in):
    if isinstance(df_in, pd.Series):
        df_in = df_in.reset_index()
        df_in.columns = ["Kategori", "Jumlah"]
    cols = [str(c) for c in df_in.columns]
    header = "| " + " | ".join(cols) + " |"
    sep = "| " + " | ".join(["---"] * len(cols)) + " |"
    rows = ["| " + " | ".join(str(v) for v in row) + " |" for row in df_in.itertuples(index=False)]
    return "\n".join([header, sep] + rows)


def main():
    csv_name = sys.argv[1] if len(sys.argv) > 1 else "responses.csv"
    base_dir = os.path.dirname(os.path.abspath(__file__))
    csv_path = os.path.join(base_dir, csv_name)
    out_dir = os.path.join(base_dir, "output")
    os.makedirs(out_dir, exist_ok=True)

    if not os.path.exists(csv_path):
        print(f"File tidak ditemukan: {csv_path}")
        sys.exit(1)

    df = pd.read_csv(csv_path)
    total = len(df)
    if total == 0:
        print("Dataset kosong.")
        sys.exit(1)

    # 1. Profil responden
    profil_cols = [
        c for c in ["Peran", "Rentang usia", "Frekuensi pembayaran digital", "Urutan situs yang dicoba"]
        if c in df.columns
    ]
    profil_lines = []
    for col in profil_cols:
        counts = df[col].value_counts()
        profil_lines.append(f"### {col}\n" + df_to_md(counts) + "\n")

    # 2. Tingkat keberhasilan tugas
    task_cols = {
        "Situs A - Tugas 1": "A_T1_berhasil",
        "Situs A - Tugas 2": "A_T2_berhasil",
        "Situs A - Tugas 3": "A_T3_berhasil",
        "Situs B - Tugas 1": "B_T1_berhasil",
        "Situs B - Tugas 2": "B_T2_berhasil",
        "Situs B - Tugas 3": "B_T3_berhasil",
    }
    success_rows = []
    for label, col in task_cols.items():
        if col in df.columns:
            vc = df[col].value_counts()
            ya = int(vc.get("Ya", 0))
            sulit = int(vc.get("Ya dengan kesulitan", 0))
            tidak = int(vc.get("Tidak", 0))
            success_rows.append({
                "Tugas": label,
                "Ya": ya,
                "Ya dengan kesulitan": sulit,
                "Tidak": tidak,
                "Berhasil Penuh (%)": round((ya / total) * 100, 1),
                "Selesai Total (%)": round(((ya + sulit) / total) * 100, 1),
            })
    df_success = pd.DataFrame(success_rows)

    # 3. Rata-rata SEQ (1-7)
    seq_pairs = [
        ("Tugas 1", "A_T1_SEQ", "B_T1_SEQ"),
        ("Tugas 2", "A_T2_SEQ", "B_T2_SEQ"),
        ("Tugas 3", "A_T3_SEQ", "B_T3_SEQ"),
    ]
    seq_rows = []
    for task_label, col_a, col_b in seq_pairs:
        if col_a in df.columns and col_b in df.columns:
            seq_rows.append({
                "Tugas": task_label,
                "Rata-rata SEQ Situs A": round(pd.to_numeric(df[col_a], errors="coerce").mean(), 2),
                "Rata-rata SEQ Situs B": round(pd.to_numeric(df[col_b], errors="coerce").mean(), 2),
            })
    df_seq = pd.DataFrame(seq_rows)

    # 4. Rata-rata skala 1-5
    likert_pairs = [
        ("Mudah dipahami", "A_mudah_dipahami", "B_mudah_dipahami"),
        ("Langkah berikutnya jelas", "A_langkah_jelas", "B_langkah_jelas"),
        ("Yakin tidak salah bayar", "A_yakin_tidak_salah_bayar", "B_yakin_tidak_salah_bayar"),
    ]
    likert_rows = []
    for label, col_a, col_b in likert_pairs:
        if col_a in df.columns and col_b in df.columns:
            likert_rows.append({
                "Pernyataan": label,
                "Rata-rata Situs A (1-5)": round(pd.to_numeric(df[col_a], errors="coerce").mean(), 2),
                "Rata-rata Situs B (1-5)": round(pd.to_numeric(df[col_b], errors="coerce").mean(), 2),
            })
    df_likert = pd.DataFrame(likert_rows)

    # 5. Preferensi A vs B
    pref_col = "Situs lebih disukai"
    pref_series = df[pref_col].value_counts() if pref_col in df.columns else pd.Series(dtype=int)

    # 6. Ringkasan jawaban terbuka
    open_cols = [c for c in ["Alasan", "Bagian membingungkan", "Saran"] if c in df.columns]
    open_lines = []
    for col in open_cols:
        items = [f"- {str(x).strip()}" for x in df[col].dropna() if str(x).strip() and str(x).strip() != "-"]
        open_lines.append(f"### {col}\n" + ("\n".join(items) if items else "- (kosong)") + "\n")

    # Simpan ringkasan markdown ke output/summary.md
    summary_path = os.path.join(out_dir, "summary.md")
    with open(summary_path, "w", encoding="utf-8") as f:
        f.write(f"# Ringkasan Hasil Analisis ({os.path.basename(csv_path)})\n\n")
        f.write(f"**Jumlah Responden:** {total}\n\n")
        f.write("## Profil Responden\n\n" + "\n".join(profil_lines) + "\n")
        if not df_success.empty:
            f.write("## Tingkat Keberhasilan Tugas\n\n" + df_to_md(df_success) + "\n\n")
        if not df_seq.empty:
            f.write("## Rata-rata SEQ (Skala 1–7)\n\n" + df_to_md(df_seq) + "\n\n")
        if not df_likert.empty:
            f.write("## Rata-rata Skala Persetujuan (1–5)\n\n" + df_to_md(df_likert) + "\n\n")
        if not pref_series.empty:
            f.write("## Preferensi Situs A vs B\n\n" + df_to_md(pref_series) + "\n\n")
        f.write("## Jawaban Terbuka\n\n" + "\n".join(open_lines))

    # Buat grafik
    if not df_seq.empty:
        ax = df_seq.set_index("Tugas").plot(kind="bar", ylim=(0, 7.5), rot=0, color=["#64748b", "#1d4ed8"])
        ax.set_title("Perbandingan Rata-rata SEQ (Skala 1-7)")
        ax.set_ylabel("Skor SEQ")
        plt.tight_layout()
        plt.savefig(os.path.join(out_dir, "seq_comparison.png"), dpi=150)
        plt.close()

    if not df_likert.empty:
        ax = df_likert.set_index("Pernyataan").plot(kind="bar", ylim=(0, 5.5), rot=10, color=["#64748b", "#1d4ed8"])
        ax.set_title("Perbandingan Skala Persepsi UX (1-5)")
        ax.set_ylabel("Skor Rata-rata")
        plt.tight_layout()
        plt.savefig(os.path.join(out_dir, "likert_comparison.png"), dpi=150)
        plt.close()

    if not pref_series.empty:
        ax = pref_series.plot(kind="bar", rot=0, color=["#1d4ed8", "#64748b", "#94a3b8"])
        ax.set_title("Preferensi Responden (Situs A vs Situs B)")
        ax.set_ylabel("Jumlah Responden")
        plt.tight_layout()
        plt.savefig(os.path.join(out_dir, "preference_chart.png"), dpi=150)
        plt.close()

    print(f"Analisis selesai. Hasil disimpan di: {out_dir}")


if __name__ == "__main__":
    main()
