<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/layout.php';

$pdo = get_db();
$paymentId = (int) ($_SESSION['last_payment_id'] ?? 0);
if ($paymentId <= 0) {
    redirect_to('index.php');
}

$stmt = $pdo->prepare(
    'SELECT p.ref_code, p.paid_at, b.jenis, b.semester, b.nominal, b.status, s.nama AS student_name
     FROM payments p
     JOIN bills b ON b.id = p.bill_id
     JOIN students s ON s.id = b.student_id
     WHERE p.id = :pid AND p.status = "sukses"
     LIMIT 1'
);
$stmt->execute(['pid' => $paymentId]);
$receipt = $stmt->fetch();
if (!$receipt) {
    redirect_to('index.php');
}

render_page_start('Pembayaran Berhasil');
render_desktop_stage_start();
render_phone_start('Pembayaran Berhasil');
?>
<section class="card card--success" aria-label="Status Pembayaran Berhasil">
  <div class="card-header-row">
    <div>
      <p class="card-kicker">Status Pembayaran</p>
      <h2 class="card-title">Pembayaran Selesai</h2>
    </div>
    <?php render_status_badge('lunas'); ?>
  </div>

  <p class="card-amount"><?= e(format_rupiah((int) $receipt['nominal'])) ?></p>

  <hr class="divider">

  <div class="info-list">
    <div class="info-row">
      <span class="info-label">Tagihan</span>
      <span class="info-value"><?= e($receipt['jenis']) ?></span>
    </div>
    <div class="info-row">
      <span class="info-label">Semester</span>
      <span class="info-value"><?= e($receipt['semester']) ?></span>
    </div>
    <div class="info-row">
      <span class="info-label">Mahasiswa</span>
      <span class="info-value"><?= e($receipt['student_name']) ?></span>
    </div>
    <div class="info-row">
      <span class="info-label">No. Referensi</span>
      <span class="info-value"><?= e($receipt['ref_code']) ?></span>
    </div>
  </div>
</section>

<div class="notif-box" role="status">
  Notifikasi status pembayaran telah dikirim ke aplikasi dan nomor terdaftar Anda (simulasi).
</div>

<a href="index.php" class="btn-primary">Kembali ke Keuangan</a>
<?php
render_phone_end();
render_desktop_stage_end();
render_page_end();
