<?php
declare(strict_types=1);

function state_secret(): string
{
    return getenv('APP_SECRET') ?: 'myumm-parent-simulasi-tugas-kuliah-secret';
}

$GLOBALS['_myumm_state_cache'] = null;

function load_app_state(): array
{
    if ($GLOBALS['_myumm_state_cache'] !== null) {
        return $GLOBALS['_myumm_state_cache'];
    }

    $raw = $_COOKIE['myumm_state'] ?? '';
    if ($raw !== '' && str_contains($raw, '.')) {
        [$payloadB64, $sig] = explode('.', $raw, 2);
        $expected = hash_hmac('sha256', $payloadB64, state_secret());
        if (hash_equals($expected, $sig)) {
            $decoded = json_decode(base64_decode($payloadB64), true);
            if (is_array($decoded)) {
                $GLOBALS['_myumm_state_cache'] = $decoded;
                return $GLOBALS['_myumm_state_cache'];
            }
        }
    }

    $GLOBALS['_myumm_state_cache'] = [];
    return $GLOBALS['_myumm_state_cache'];
}

function save_app_state(array $state): void
{
    $GLOBALS['_myumm_state_cache'] = $state;
    $payloadB64 = base64_encode(json_encode($state, JSON_UNESCAPED_UNICODE));
    $sig = hash_hmac('sha256', $payloadB64, state_secret());
    $cookieVal = $payloadB64 . '.' . $sig;
    $_COOKIE['myumm_state'] = $cookieVal;
    if (!headers_sent()) {
        setcookie('myumm_state', $cookieVal, [
            'expires'  => time() + 86400,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
}

function get_state(string $key, mixed $default = null): mixed
{
    $state = load_app_state();
    return $state[$key] ?? $default;
}

function set_state(string $key, mixed $value): void
{
    $state = load_app_state();
    $state[$key] = $value;
    save_app_state($state);
}

function clear_flow_state(): void
{
    $csrf = get_state('csrf_token');
    $next = $csrf ? ['csrf_token' => $csrf] : [];
    save_app_state($next);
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
    $token = get_state('csrf_token', '');
    if ($token === '') {
        $token = bin2hex(random_bytes(32));
        set_state('csrf_token', $token);
    }
    return $token;
}

function verify_csrf(?string $token): void
{
    $sessionToken = (string) get_state('csrf_token', '');
    if (!$token || $sessionToken === '' || !hash_equals($sessionToken, $token)) {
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
    clear_flow_state();
}
