<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/layout.php';

$pdo = get_db();
$billId = (int) get_state('selected_bill_id', 0);
if ($billId <= 0) {
    redirect_to('pilih.php');
}

$stmt = $pdo->prepare('SELECT * FROM bills WHERE id = :id AND student_id = 1 LIMIT 1');
$stmt->execute(['id' => $billId]);
$bill = $stmt->fetch();
if (!$bill || $bill['status'] !== 'belum_dibayar') {
    redirect_to('pilih.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf($_POST['csrf_token'] ?? null);
    $mode = $_POST['mode'] ?? 'pay';
    $refCode = 'SIM-' . date('Y') . '-' . random_int(1000, 9999);

    if ($mode === 'error') {
        $stmtPay = $pdo->prepare(
            "INSERT INTO payments (bill_id, status, ref_code) VALUES (:bill_id, 'gagal', :ref_code)"
        );
        $stmtPay->execute(['bill_id' => $bill['id'], 'ref_code' => $refCode]);
        set_state('last_error_bill_id', (int) $bill['id']);
        redirect_to('error.php');
    }

    $pdo->beginTransaction();
    try {
        $stmtUpd = $pdo->prepare("UPDATE bills SET status = 'lunas' WHERE id = :id");
        $stmtUpd->execute(['id' => $bill['id']]);

        $driver = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
        if ($driver === 'pgsql') {
            $stmtPay = $pdo->prepare(
                "INSERT INTO payments (bill_id, status, ref_code) VALUES (:bill_id, 'sukses', :ref_code) RETURNING id"
            );
            $stmtPay->execute(['bill_id' => $bill['id'], 'ref_code' => $refCode]);
            $paymentId = (int) $stmtPay->fetchColumn();
        } else {
            $stmtPay = $pdo->prepare(
                "INSERT INTO payments (bill_id, status, ref_code) VALUES (:bill_id, 'sukses', :ref_code)"
            );
            $stmtPay->execute(['bill_id' => $bill['id'], 'ref_code' => $refCode]);
            $paymentId = (int) $pdo->lastInsertId();
        }

        $pesan = sprintf(
            'Pembayaran %s (%s) sebesar %s berhasil dan berstatus Lunas.',
            $bill['jenis'],
            $bill['semester'],
            format_rupiah((int) $bill['nominal'])
        );
        $stmtNotif = $pdo->prepare(
            'INSERT INTO notifications (guardian_id, bill_id, pesan) VALUES (1, :bill_id, :pesan)'
        );
        $stmtNotif->execute(['bill_id' => $bill['id'], 'pesan' => $pesan]);

        $pdo->commit();
        set_state('last_payment_id', $paymentId);
        redirect_to('berhasil.php');
    } catch (Throwable $e) {
        $pdo->rollBack();
        set_state('last_error_bill_id', (int) $bill['id']);
        redirect_to('error.php');
    }
}

$stmtStudent = $pdo->prepare('SELECT * FROM students WHERE id = 1 LIMIT 1');
$stmtStudent->execute();
$student = $stmtStudent->fetch();

$token = e(csrf_token());

render_page_start('Bayar');
render_desktop_stage_start();
render_phone_start('Bayar', 'ringkasan.php', 'Kembali ke Ringkasan Konfirmasi');
render_step_indicator(3, 3);
?>
<p class="guidance-text">
  Periksa kembali ringkasan akhir di bawah ini. Ini hanya simulasi tugas kuliah, tidak ada pembayaran sungguhan.
</p>

<section class="card card--highlighted" aria-label="Ringkasan Akhir Pembayaran">
  <p class="card-kicker">Ringkasan Akhir</p>
  <h2 class="card-title"><?= e($bill['jenis']) ?></h2>
  <p class="card-amount"><?= e(format_rupiah((int) $bill['nominal'])) ?></p>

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
      <span class="info-label">Metode</span>
      <span class="info-value">Virtual Account (Simulasi)</span>
    </div>
  </div>
</section>

<form method="post" action="bayar.php" class="inline-form">
  <input type="hidden" name="csrf_token" value="<?= $token ?>">
  <input type="hidden" name="mode" value="pay">
  <button type="submit" class="btn-primary">Konfirmasi &amp; Bayar</button>
</form>

<div class="sim-trigger-row">
  <form method="post" action="bayar.php" class="inline-form">
    <input type="hidden" name="csrf_token" value="<?= $token ?>">
    <input type="hidden" name="mode" value="error">
    <button type="submit" class="btn-sim-trigger">Simulasi Error</button>
  </form>
</div>
<?php
render_phone_end();
render_desktop_stage_end();
render_page_end();
