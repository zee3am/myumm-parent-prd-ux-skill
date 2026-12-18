<?php
/**
 * Salin file ini menjadi config.php dan sesuaikan dengan konfigurasi MySQL lokal/hosting Anda.
 * Jangan pernah meng-commit config.php ke Git.
 */
return [
    'db_host' => getenv('DB_HOST') ?: '127.0.0.1',
    'db_port' => getenv('DB_PORT') ?: '3306',
    'db_name' => getenv('DB_NAME') ?: 'myumm_parent_ux',
    'db_user' => getenv('DB_USER') ?: 'root',
    'db_pass' => getenv('DB_PASS') ?: '',
];
