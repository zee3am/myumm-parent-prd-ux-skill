<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/layout.php';

$pdo = get_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'reset_demo') {
    verify_csrf($_POST['csrf_token'] ?? null);
    reset_demo_state($pdo);
    redirect_to('index.php');
}

[$student, $bills] = get_student_and_bills($pdo);
$isEmptyMode = isset($_GET['empty']) && $_GET['empty'] === '1';

$primaryBill = null;
$otherUnpaidCount = 0;
$hasAnyUnpaid = false;
$paidBills = [];

foreach ($bills as $b) {
    if ((int) $b['is_primary'] === 1 && $primaryBill === null) {
        $primaryBill = $b;
    }
    if ($b['status'] === 'belum_dibayar') {
        $hasAnyUnpaid = true;
    } else {
        $paidBills[] = $b;
    }
}
if ($primaryBill === null && count($bills) > 0) {
    $primaryBill = $bills[0];
}
foreach ($bills as $b) {
    if ($primaryBill !== null && $b['id'] !== $primaryBill['id'] && $b['status'] === 'belum_dibayar') {
        $otherUnpaidCount++;
    }
}

$token = e(csrf_token());

render_page_start($isEmptyMode ? 'Tidak Ada Tagihan' : 'Keuangan');
render_desktop_stage_start();

if ($isEmptyMode) {
    render_phone_start('Keuangan', 'index.php', 'Kembali ke Keuangan');
    ?>
    <section class="card" aria-label="Informasi Mahasiswa">
      <p class="card-kicker">Data Anak</p>
      <h2 class="card-title"><?= e($student['nama']) ?></h2>
      <div class="info-list">
        <div class="info-row">
          <span class="info-label">Semester Aktif</span>
          <span class="info-value"><?= e($student['semester_aktif']) ?></span>
        </div>
      </div>
    </section>

    <section class="card card--muted" aria-label="Tidak Ada Tagihan">
      <p class="card-kicker">Status Tagihan</p>
      <h2 class="card-title">Tidak ada tagihan yang perlu dibayar</h2>
      <p class="guidance-text">
        Semua tagihan anak Anda pada semester ini sudah selesai.
      </p>
    </section>

    <a href="index.php" class="btn-primary">Kembali</a>
    <?php
    render_phone_end();
} else {
    render_phone_start('Keuangan');
    ?>
    <section class="card" aria-label="Informasi Mahasiswa">
      <p class="card-kicker">Data Anak</p>
      <h2 class="card-title"><?= e($student['nama']) ?></h2>
      <div class="info-list">
        <div class="info-row">
          <span class="info-label">NIM</span>
          <span class="info-value"><?= e($student['nim']) ?></span>
        </div>
        <div class="info-row">
          <span class="info-label">Program Studi</span>
          <span class="info-value"><?= e($student['prodi']) ?></span>
        </div>
        <div class="info-row">
          <span class="info-label">Semester Aktif</span>
          <span class="info-value"><?= e($student['semester_aktif']) ?></span>
        </div>
      </div>
    </section>

    <p class="guidance-text">
      <?= $primaryBill['status'] === 'belum_dibayar'
          ? 'Periksa tagihan semester berjalan anak Anda di bawah ini, lalu tekan Bayar Tagihan.'
          : 'Tagihan utama semester berjalan sudah lunas.' ?>
    </p>

    <section
      class="card <?= $primaryBill['status'] === 'lunas' ? 'card--success' : 'card--highlighted' ?>"
      aria-label="Ringkasan Tagihan Semester Berjalan"
    >
      <div class="card-header-row">
        <div>
          <p class="card-kicker"><?= e($primaryBill['semester']) ?></p>
          <h2 class="card-title"><?= e($primaryBill['jenis']) ?></h2>
        </div>
        <?php render_status_badge($primaryBill['status']); ?>
      </div>

      <p class="card-amount"><?= e(format_rupiah((int) $primaryBill['nominal'])) ?></p>

      <hr class="divider">

      <div class="info-list">
        <div class="info-row">
          <span class="info-label">Batas Bayar</span>
          <span class="info-value"><?= e(format_tanggal($primaryBill['due_date'])) ?></span>
        </div>
        <?php if ($otherUnpaidCount > 0): ?>
          <div class="info-row">
            <span class="info-label">Tagihan Lainnya</span>
            <span class="info-value"><?= e((string) $otherUnpaidCount) ?> belum dibayar</span>
          </div>
        <?php endif; ?>
      </div>

      <?php if ($hasAnyUnpaid): ?>
        <a href="pilih.php" class="btn-primary">Bayar Tagihan</a>
      <?php else: ?>
        <form method="post" action="index.php" class="inline-form">
          <input type="hidden" name="csrf_token" value="<?= $token ?>">
          <input type="hidden" name="action" value="reset_demo">
          <button type="submit" class="btn-secondary">Ulangi Simulasi</button>
        </form>
      <?php endif; ?>
    </section>

    <?php if (count($paidBills) > 0): ?>
      <h2 class="section-heading">Riwayat Pembayaran</h2>
      <?php foreach ($paidBills as $pb): ?>
        <section class="card card--muted" aria-label="Riwayat <?= e($pb['jenis']) ?>">
          <div class="card-header-row">
            <div>
              <p class="card-kicker"><?= e($pb['semester']) ?></p>
              <h3 class="card-title card-title--sm"><?= e($pb['jenis']) ?></h3>
            </div>
            <?php render_status_badge($pb['status']); ?>
          </div>
          <p class="card-amount card-amount--sm"><?= e(format_rupiah((int) $pb['nominal'])) ?></p>
        </section>
      <?php endforeach; ?>
    <?php endif; ?>

    <div class="sim-trigger-row">
      <a href="index.php?empty=1" class="btn-sim-trigger">Simulasi Kosong</a>
    </div>
    <?php
    render_phone_end();
}

render_desktop_stage_end();
render_page_end();
