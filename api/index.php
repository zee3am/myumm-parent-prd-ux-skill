<?php
declare(strict_types=1);

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$file = basename($path);

if ($file === '' || $path === '/') {
    $file = 'index.php';
}

$allowed = [
    'index.php',
    'pilih.php',
    'ringkasan.php',
    'bayar.php',
    'berhasil.php',
    'error.php',
    'wireframe.php',
];

if (!in_array($file, $allowed, true)) {
    http_response_code(404);
    echo 'Halaman tidak ditemukan.';
    exit;
}

chdir(dirname(__DIR__));
require dirname(__DIR__) . '/' . $file;
