<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/layout.php';

$pdo = get_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf($_POST['csrf_token'] ?? null);
    $billId = filter_input(INPUT_POST, 'bill_id', FILTER_VALIDATE_INT);
    if (!$billId) {
        redirect_to('pilih.php');
    }

    $stmt = $pdo->prepare('SELECT id FROM bills WHERE id = :id AND student_id = 1 AND status = "belum_dibayar" LIMIT 1');
    $stmt->execute(['id' => $billId]);
    if ($stmt->fetch()) {
        $_SESSION['selected_bill_id'] = $billId;
        redirect_to('ringkasan.php');
    }
    redirect_to('pilih.php');
}

[$student, $bills] = get_student_and_bills($pdo);
$primaryBill = null;
$otherBills = [];
foreach ($bills as $b) {
    if ((int) $b['is_primary'] === 1 && $primaryBill === null) {
        $primaryBill = $b;
    } else {
        $otherBills[] = $b;
    }
}
if ($primaryBill === null && count($bills) > 0) {
    $primaryBill = array_shift($otherBills);
}

$token = e(csrf_token());

render_page_start('Pilih Tagihan');
render_desktop_stage_start();
render_phone_start('Pilih Tagihan', 'index.php', 'Kembali ke Keuangan');
render_step_indicator(1, 3);
?>
<p class="guidance-text">
  Pilih tagihan yang ingin Anda bayar. Setelah ini Anda akan melihat ringkasan.
</p>

<section
  class="card <?= $primaryBill['status'] === 'belum_dibayar' ? 'card--highlighted' : 'card--muted' ?>"
  aria-label="Tagihan Utama Semester Ini"
>
  <div class="card-header-row">
    <div>
      <p class="card-kicker">Tagihan Utama Semester Ini</p>
      <h2 class="card-title"><?= e($primaryBill['jenis']) ?></h2>
    </div>
    <?php render_status_badge($primaryBill['status']); ?>
  </div>

  <div class="info-list">
    <div class="info-row">
      <span class="info-label">Semester</span>
      <span class="info-value"><?= e($primaryBill['semester']) ?></span>
    </div>
    <div class="info-row">
      <span class="info-label">Nominal</span>
      <span class="info-value"><?= e(format_rupiah((int) $primaryBill['nominal'])) ?></span>
    </div>
  </div>

  <?php if ($primaryBill['status'] === 'belum_dibayar'): ?>
    <form method="post" action="pilih.php" class="inline-form">
      <input type="hidden" name="csrf_token" value="<?= $token ?>">
      <input type="hidden" name="bill_id" value="<?= e((string) $primaryBill['id']) ?>">
      <button type="submit" class="btn-primary">Lanjut ke Ringkasan</button>
    </form>
  <?php endif; ?>
</section>

<h2 class="section-heading">Tagihan lainnya</h2>

<?php foreach ($otherBills as $bill): ?>
  <section class="card card--muted" aria-label="<?= e($bill['jenis']) ?>">
    <div class="card-header-row">
      <div>
        <p class="card-kicker"><?= e($bill['semester']) ?></p>
        <h3 class="card-title card-title--sm"><?= e($bill['jenis']) ?></h3>
      </div>
      <?php render_status_badge($bill['status']); ?>
    </div>

    <p class="card-amount card-amount--sm"><?= e(format_rupiah((int) $bill['nominal'])) ?></p>

    <?php if ($bill['status'] === 'belum_dibayar'): ?>
      <form method="post" action="pilih.php" class="inline-form">
        <input type="hidden" name="csrf_token" value="<?= $token ?>">
        <input type="hidden" name="bill_id" value="<?= e((string) $bill['id']) ?>">
        <button type="submit" class="btn-secondary">Pilih Tagihan Ini</button>
      </form>
    <?php endif; ?>
  </section>
<?php endforeach; ?>
<?php
render_phone_end();
render_desktop_stage_end();
render_page_end();
