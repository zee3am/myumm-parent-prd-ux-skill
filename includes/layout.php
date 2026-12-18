<?php
declare(strict_types=1);

function render_page_start(string $title, bool $isWireframePage = false): void
{
    if (!$isWireframePage) {
        csrf_token();
    }
    $safeTitle = e($title);
    $bodyClass = $isWireframePage ? 'wireframe-body' : '';
    echo <<<HTML
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{$safeTitle} — myUMM Parent (Simulasi)</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="{$bodyClass}">
HTML;
}

function render_desktop_stage_start(): void
{
    $token = e(csrf_token());
    echo '<div class="desktop-stage">';
    echo '<div class="desktop-toolbar">';
    echo '<a class="toolbar-pill" href="wireframe.php">Lihat Halaman Wireframe</a>';
    echo '<form method="post" action="index.php" class="inline-form">';
    echo '<input type="hidden" name="csrf_token" value="' . $token . '">';
    echo '<input type="hidden" name="action" value="reset_demo">';
    echo '<button type="submit" class="toolbar-pill">Reset Simulasi</button>';
    echo '</form>';
    echo '</div>';
}

function render_desktop_stage_end(): void
{
    echo '</div>';
}

function render_phone_start(string $headerTitle, ?string $backUrl = null, string $backLabel = 'Kembali', bool $isWireframe = false): void
{
    $frameClass = $isWireframe ? 'phone-frame phone-frame--wireframe' : 'phone-frame';
    echo '<div class="' . $frameClass . '">';
    echo '<div class="sim-banner">Data Contoh &bull; Prototype Tugas Kuliah (Bukan Aplikasi Resmi)</div>';
    echo '<header class="app-header">';
    if ($backUrl !== null) {
        echo '<a class="back-btn" href="' . e($backUrl) . '" aria-label="' . e($backLabel) . '">&larr;</a>';
    }
    echo '<div class="header-titles">';
    echo '<p class="header-app-name">myUMM Parent (Simulasi)</p>';
    echo '<h1 class="header-screen-title">' . e($headerTitle) . '</h1>';
    echo '</div></header>';
    echo '<main class="screen-body">';
}

function render_phone_end(): void
{
    echo '</main></div>';
}

function render_step_indicator(int $currentStep, int $totalSteps = 3): void
{
    echo '<div class="step-box" aria-label="Langkah ' . $currentStep . ' dari ' . $totalSteps . '">';
    echo '<p class="step-label">Langkah ' . $currentStep . ' dari ' . $totalSteps . '</p>';
    echo '<div class="step-bars" aria-hidden="true">';
    for ($i = 1; $i <= $totalSteps; $i++) {
        $cls = $i <= $currentStep ? 'step-bar step-bar--active' : 'step-bar';
        echo '<div class="' . $cls . '"></div>';
    }
    echo '</div></div>';
}

function render_status_badge(string $status): void
{
    if ($status === 'lunas') {
        echo '<span class="status-badge status-badge--paid">Lunas</span>';
    } elseif ($status === 'gagal') {
        echo '<span class="status-badge status-badge--error">Gagal</span>';
    } else {
        echo '<span class="status-badge status-badge--unpaid">Belum dibayar</span>';
    }
}

function render_page_end(): void
{
    echo '<script src="assets/js/app.js"></script></body></html>';
}
