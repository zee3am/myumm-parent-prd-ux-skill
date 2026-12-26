<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/layout.php';

$pdo = get_db();
$billId = (int) (get_state('last_error_bill_id') ?? get_state('selected_bill_id') ?? 1);

$stmt = $pdo->prepare('SELECT * FROM bills WHERE id = :id AND student_id = 1 LIMIT 1');
$stmt->execute(['id' => $billId]);
$bill = $stmt->fetch();
if (!$bill) {
    redirect_to('index.php');
}

render_page_start('Pembayaran Gagal');
render_desktop_stage_start();
render_phone_start('Pembayaran Gagal', 'bayar.php', 'Kembali ke Bayar');
?>
<section class="card card--error" role="alert" aria-label="Status Pembayaran Gagal">
  <div class="card-header-row">
    <div>
      <p class="card-kicker">Gangguan Simulasi</p>
      <h2 class="card-title">Pembayaran Tidak Berhasil</h2>
    </div>
    <?php render_status_badge('gagal'); ?>
  </div>

  <p class="guidance-text">
    Koneksi simulasi terputus saat memproses pembayaran untuk
    <strong><?= e($bill['jenis']) ?></strong> (<?= e(format_rupiah((int) $bill['nominal'])) ?>).
  </p>

  <div class="error-reassurance">
    Dana Anda aman dan tidak terpotong. Status tagihan tetap Belum dibayar.
  </div>
</section>

<a href="bayar.php" class="btn-primary">Coba Lagi</a>
<a href="index.php" class="btn-link">Kembali ke Keuangan</a>
<?php
render_phone_end();
render_desktop_stage_end();
render_page_end();
