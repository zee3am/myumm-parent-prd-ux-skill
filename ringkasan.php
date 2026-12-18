<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/layout.php';

$pdo = get_db();
$billId = (int) ($_SESSION['selected_bill_id'] ?? 0);
if ($billId <= 0) {
    redirect_to('pilih.php');
}

$stmt = $pdo->prepare('SELECT * FROM bills WHERE id = :id AND student_id = 1 LIMIT 1');
$stmt->execute(['id' => $billId]);
$bill = $stmt->fetch();
if (!$bill || $bill['status'] !== 'belum_dibayar') {
    redirect_to('pilih.php');
}

$stmtStudent = $pdo->prepare('SELECT * FROM students WHERE id = 1 LIMIT 1');
$stmtStudent->execute();
$student = $stmtStudent->fetch();

render_page_start('Ringkasan Konfirmasi');
render_desktop_stage_start();
render_phone_start('Ringkasan Konfirmasi', 'pilih.php', 'Kembali ke Pilih Tagihan');
render_step_indicator(2, 3);
?>
<p class="confirm-sentence">
  <strong>Anda akan membayar:</strong> <?= e($bill['jenis']) ?>, <?= e($bill['semester']) ?>, <?= e(format_rupiah((int) $bill['nominal'])) ?>
</p>

<section class="card" aria-label="Detail Tagihan yang Dipilih">
  <div class="card-header-row">
    <div>
      <p class="card-kicker">Detail Tagihan</p>
      <h2 class="card-title"><?= e($bill['jenis']) ?></h2>
    </div>
    <?php render_status_badge($bill['status']); ?>
  </div>

  <hr class="divider">

  <div class="info-list">
    <div class="info-row">
      <span class="info-label">Mahasiswa</span>
      <span class="info-value"><?= e($student['nama']) ?></span>
    </div>
    <div class="info-row">
      <span class="info-label">Semester</span>
      <span class="info-value"><?= e($bill['semester']) ?></span>
    </div>
    <div class="info-row">
      <span class="info-label">Nominal</span>
      <span class="info-value"><?= e(format_rupiah((int) $bill['nominal'])) ?></span>
    </div>
    <div class="info-row">
      <span class="info-label">Batas Bayar</span>
      <span class="info-value"><?= e(format_tanggal($bill['due_date'])) ?></span>
    </div>
  </div>
</section>

<a href="bayar.php" class="btn-primary">Lanjut</a>

<a href="pilih.php" class="btn-link">Bukan tagihan ini? Pilih tagihan lain</a>
<?php
render_phone_end();
render_desktop_stage_end();
render_page_end();
