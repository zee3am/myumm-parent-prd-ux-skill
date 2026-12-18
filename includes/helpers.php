<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function format_rupiah(int $amount): string
{
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

function format_tanggal(string $dateStr): string
{
    $months = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $ts = strtotime($dateStr);
    if ($ts === false) {
        return $dateStr;
    }
    $day = (int) date('j', $ts);
    $month = $months[(int) date('n', $ts)] ?? date('F', $ts);
    $year = date('Y', $ts);
    return $day . ' ' . $month . ' ' . $year;
}

function status_label(string $status): string
{
    return $status === 'lunas' ? 'Lunas' : 'Belum dibayar';
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): void
{
    $sessionToken = $_SESSION['csrf_token'] ?? '';
    if (!$token || !$sessionToken || !hash_equals($sessionToken, $token)) {
        http_response_code(403);
        exit('Permintaan tidak valid (token keamanan tidak cocok).');
    }
}

function redirect_to(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function get_student_and_bills(PDO $pdo): array
{
    $stmtStudent = $pdo->prepare('SELECT * FROM students WHERE id = :id LIMIT 1');
    $stmtStudent->execute(['id' => 1]);
    $student = $stmtStudent->fetch();

    $stmtBills = $pdo->prepare('SELECT * FROM bills WHERE student_id = :sid ORDER BY is_primary DESC, id ASC');
    $stmtBills->execute(['sid' => 1]);
    $bills = $stmtBills->fetchAll();

    return [$student, $bills];
}

function reset_demo_state(PDO $pdo): void
{
    $pdo->beginTransaction();
    try {
        $pdo->exec("UPDATE bills SET status = 'belum_dibayar' WHERE id IN (1, 2)");
        $pdo->exec("UPDATE bills SET status = 'lunas' WHERE id = 3");
        $pdo->exec("DELETE FROM notifications");
        $pdo->exec("DELETE FROM payments");
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
    unset($_SESSION['selected_bill_id'], $_SESSION['last_payment_id'], $_SESSION['last_error_bill_id']);
}
