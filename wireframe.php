<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/layout.php';

$pdo = get_db();
[$student, $bills] = get_student_and_bills($pdo);

$primaryBill = $bills[0];
$otherBills = array_slice($bills, 1);

render_page_start('Wireframe 7 Layar', true);
?>
<div class="wireframe-page">
  <header class="wireframe-header">
    <div>
      <h1 class="wireframe-title">myUMM Parent — Wireframe Alur Pembayaran Tagihan (Repo B: PRD + UX Skill)</h1>
      <p class="wireframe-subtitle">Tampilan 7 layar (lebar 390 px) untuk dokumentasi tugas kuliah.</p>
    </div>
    <a href="index.php" class="toolbar-pill">&larr; Buka Prototype Interaktif</a>
  </header>

  <div class="wireframe-grid">
    <!-- 01 Keuangan -->
    <div class="wireframe-item">
      <div class="wireframe-item-label">01 — Keuangan</div>
      <?php render_phone_start('Keuangan', null, 'Kembali', true); ?>
        <section class="card">
          <p class="card-kicker">Data Anak</p>
          <h2 class="card-title"><?= e($student['nama']) ?></h2>
          <div class="info-list">
            <div class="info-row"><span class="info-label">NIM</span><span class="info-value"><?= e($student['nim']) ?></span></div>
            <div class="info-row"><span class="info-label">Program Studi</span><span class="info-value"><?= e($student['prodi']) ?></span></div>
            <div class="info-row"><span class="info-label">Semester Aktif</span><span class="info-value"><?= e($student['semester_aktif']) ?></span></div>
          </div>
        </section>
        <p class="guidance-text">Periksa tagihan semester berjalan anak Anda di bawah ini, lalu tekan Bayar Tagihan.</p>
        <section class="card card--highlighted">
          <div class="card-header-row">
            <div><p class="card-kicker"><?= e($primaryBill['semester']) ?></p><h2 class="card-title"><?= e($primaryBill['jenis']) ?></h2></div>
            <?php render_status_badge('belum_dibayar'); ?>
          </div>
          <p class="card-amount"><?= e(format_rupiah((int) $primaryBill['nominal'])) ?></p>
          <hr class="divider">
          <div class="info-list">
            <div class="info-row"><span class="info-label">Batas Bayar</span><span class="info-value"><?= e(format_tanggal($primaryBill['due_date'])) ?></span></div>
            <div class="info-row"><span class="info-label">Tagihan Lainnya</span><span class="info-value">1 belum dibayar</span></div>
          </div>
          <span class="btn-primary">Bayar Tagihan</span>
        </section>
        <h2 class="section-heading">Riwayat Pembayaran</h2>
        <section class="card card--muted">
          <div class="card-header-row">
            <div><p class="card-kicker">Semester Genap 2025/2026</p><h3 class="card-title card-title--sm">SPP / UKT Semester Genap</h3></div>
            <?php render_status_badge('lunas'); ?>
          </div>
          <p class="card-amount card-amount--sm">Rp 4.500.000</p>
        </section>
        <div class="sim-trigger-row"><span class="btn-sim-trigger">Simulasi Kosong</span></div>
      <?php render_phone_end(); ?>
    </div>

    <!-- 02 Pilih Tagihan -->
    <div class="wireframe-item">
      <div class="wireframe-item-label">02 — Pilih Tagihan (Langkah 1 dari 3)</div>
      <?php render_phone_start('Pilih Tagihan', '#', 'Kembali', true); ?>
        <?php render_step_indicator(1, 3); ?>
        <p class="guidance-text">Pilih tagihan yang ingin Anda bayar. Setelah ini Anda akan melihat ringkasan.</p>
        <section class="card card--highlighted">
          <div class="card-header-row">
            <div><p class="card-kicker">Tagihan Utama Semester Ini</p><h2 class="card-title"><?= e($primaryBill['jenis']) ?></h2></div>
            <?php render_status_badge('belum_dibayar'); ?>
          </div>
          <div class="info-list">
            <div class="info-row"><span class="info-label">Semester</span><span class="info-value"><?= e($primaryBill['semester']) ?></span></div>
            <div class="info-row"><span class="info-label">Nominal</span><span class="info-value"><?= e(format_rupiah((int) $primaryBill['nominal'])) ?></span></div>
          </div>
          <span class="btn-primary">Lanjut ke Ringkasan</span>
        </section>
        <h2 class="section-heading">Tagihan lainnya</h2>
        <?php foreach ($otherBills as $ob): ?>
          <section class="card card--muted">
            <div class="card-header-row">
              <div><p class="card-kicker"><?= e($ob['semester']) ?></p><h3 class="card-title card-title--sm"><?= e($ob['jenis']) ?></h3></div>
              <?php render_status_badge($ob['status']); ?>
            </div>
            <p class="card-amount card-amount--sm"><?= e(format_rupiah((int) $ob['nominal'])) ?></p>
            <?php if ($ob['status'] === 'belum_dibayar'): ?>
              <span class="btn-secondary">Pilih Tagihan Ini</span>
            <?php endif; ?>
          </section>
        <?php endforeach; ?>
      <?php render_phone_end(); ?>
    </div>

    <!-- 03 Ringkasan Konfirmasi -->
    <div class="wireframe-item">
      <div class="wireframe-item-label">03 — Ringkasan Konfirmasi (Langkah 2 dari 3)</div>
      <?php render_phone_start('Ringkasan Konfirmasi', '#', 'Kembali', true); ?>
        <?php render_step_indicator(2, 3); ?>
        <p class="confirm-sentence"><strong>Anda akan membayar:</strong> <?= e($primaryBill['jenis']) ?>, <?= e($primaryBill['semester']) ?>, <?= e(format_rupiah((int) $primaryBill['nominal'])) ?></p>
        <section class="card">
          <div class="card-header-row">
            <div><p class="card-kicker">Detail Tagihan</p><h2 class="card-title"><?= e($primaryBill['jenis']) ?></h2></div>
            <?php render_status_badge('belum_dibayar'); ?>
          </div>
          <hr class="divider">
          <div class="info-list">
            <div class="info-row"><span class="info-label">Mahasiswa</span><span class="info-value"><?= e($student['nama']) ?></span></div>
            <div class="info-row"><span class="info-label">Semester</span><span class="info-value"><?= e($primaryBill['semester']) ?></span></div>
            <div class="info-row"><span class="info-label">Nominal</span><span class="info-value"><?= e(format_rupiah((int) $primaryBill['nominal'])) ?></span></div>
            <div class="info-row"><span class="info-label">Batas Bayar</span><span class="info-value"><?= e(format_tanggal($primaryBill['due_date'])) ?></span></div>
          </div>
        </section>
        <span class="btn-primary">Lanjut</span>
        <span class="btn-link">Bukan tagihan ini? Pilih tagihan lain</span>
      <?php render_phone_end(); ?>
    </div>

    <!-- 04 Bayar -->
    <div class="wireframe-item">
      <div class="wireframe-item-label">04 — Bayar (Langkah 3 dari 3)</div>
      <?php render_phone_start('Bayar', '#', 'Kembali', true); ?>
        <?php render_step_indicator(3, 3); ?>
        <p class="guidance-text">Periksa kembali ringkasan akhir di bawah ini. Ini hanya simulasi tugas kuliah, tidak ada pembayaran sungguhan.</p>
        <section class="card card--highlighted">
          <p class="card-kicker">Ringkasan Akhir</p>
          <h2 class="card-title"><?= e($primaryBill['jenis']) ?></h2>
          <p class="card-amount"><?= e(format_rupiah((int) $primaryBill['nominal'])) ?></p>
          <hr class="divider">
          <div class="info-list">
            <div class="info-row"><span class="info-label">Mahasiswa</span><span class="info-value"><?= e($student['nama']) ?></span></div>
            <div class="info-row"><span class="info-label">Semester</span><span class="info-value"><?= e($primaryBill['semester']) ?></span></div>
            <div class="info-row"><span class="info-label">Metode</span><span class="info-value">Virtual Account (Simulasi)</span></div>
          </div>
        </section>
        <span class="btn-primary">Konfirmasi &amp; Bayar</span>
        <div class="sim-trigger-row"><span class="btn-sim-trigger">Simulasi Error</span></div>
      <?php render_phone_end(); ?>
    </div>

    <!-- 05 Pembayaran Berhasil -->
    <div class="wireframe-item">
      <div class="wireframe-item-label">05 — Pembayaran Berhasil</div>
      <?php render_phone_start('Pembayaran Berhasil', null, 'Kembali', true); ?>
        <section class="card card--success">
          <div class="card-header-row">
            <div><p class="card-kicker">Status Pembayaran</p><h2 class="card-title">Pembayaran Selesai</h2></div>
            <?php render_status_badge('lunas'); ?>
          </div>
          <p class="card-amount"><?= e(format_rupiah((int) $primaryBill['nominal'])) ?></p>
          <hr class="divider">
          <div class="info-list">
            <div class="info-row"><span class="info-label">Tagihan</span><span class="info-value"><?= e($primaryBill['jenis']) ?></span></div>
            <div class="info-row"><span class="info-label">Semester</span><span class="info-value"><?= e($primaryBill['semester']) ?></span></div>
            <div class="info-row"><span class="info-label">Mahasiswa</span><span class="info-value"><?= e($student['nama']) ?></span></div>
            <div class="info-row"><span class="info-label">No. Referensi</span><span class="info-value">SIM-2026-0912</span></div>
          </div>
        </section>
        <div class="notif-box">Notifikasi status pembayaran telah dikirim ke aplikasi dan nomor terdaftar Anda (simulasi).</div>
        <span class="btn-primary">Kembali ke Keuangan</span>
      <?php render_phone_end(); ?>
    </div>

    <!-- 06 Error State -->
    <div class="wireframe-item">
      <div class="wireframe-item-label">06 — Error State</div>
      <?php render_phone_start('Pembayaran Gagal', '#', 'Kembali', true); ?>
        <section class="card card--error">
          <div class="card-header-row">
            <div><p class="card-kicker">Gangguan Simulasi</p><h2 class="card-title">Pembayaran Tidak Berhasil</h2></div>
            <?php render_status_badge('gagal'); ?>
          </div>
          <p class="guidance-text">
            Koneksi simulasi terputus saat memproses pembayaran untuk <strong><?= e($primaryBill['jenis']) ?></strong> (<?= e(format_rupiah((int) $primaryBill['nominal'])) ?>).
          </p>
          <div class="error-reassurance">
            Dana Anda aman dan tidak terpotong. Status tagihan tetap Belum dibayar.
          </div>
        </section>
        <span class="btn-primary">Coba Lagi</span>
        <span class="btn-link">Kembali ke Keuangan</span>
      <?php render_phone_end(); ?>
    </div>

    <!-- 07 Empty State -->
    <div class="wireframe-item">
      <div class="wireframe-item-label">07 — Empty State</div>
      <?php render_phone_start('Keuangan', '#', 'Kembali', true); ?>
        <section class="card">
          <p class="card-kicker">Data Anak</p>
          <h2 class="card-title"><?= e($student['nama']) ?></h2>
          <div class="info-list">
            <div class="info-row"><span class="info-label">Semester Aktif</span><span class="info-value"><?= e($student['semester_aktif']) ?></span></div>
          </div>
        </section>
        <section class="card card--muted">
          <p class="card-kicker">Status Tagihan</p>
          <h2 class="card-title">Tidak ada tagihan yang perlu dibayar</h2>
          <p class="guidance-text">Semua tagihan anak Anda pada semester ini sudah selesai.</p>
        </section>
        <span class="btn-primary">Kembali</span>
      <?php render_phone_end(); ?>
    </div>
  </div>
</div>
<?php render_page_end(); ?>
