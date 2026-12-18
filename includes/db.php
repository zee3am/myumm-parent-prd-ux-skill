<?php
declare(strict_types=1);

function get_db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $databaseUrl = getenv('DATABASE_URL') ?: '';
    if ($databaseUrl !== '') {
        $parts = parse_url($databaseUrl);
        $scheme = $parts['scheme'] ?? 'postgres';
        $driver = ($scheme === 'postgres' || $scheme === 'postgresql') ? 'pgsql' : 'mysql';
        $host = $parts['host'] ?? '127.0.0.1';
        $port = (string) ($parts['port'] ?? ($driver === 'pgsql' ? '5432' : '3306'));
        $name = ltrim($parts['path'] ?? '/postgres', '/');
        $user = urldecode($parts['user'] ?? '');
        $pass = urldecode($parts['pass'] ?? '');
        $dsn = $driver === 'pgsql'
            ? sprintf('pgsql:host=%s;port=%s;dbname=%s;sslmode=require', $host, $port, $name)
            : sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $port, $name);
    } else {
        $configPath = __DIR__ . '/../config.php';
        $samplePath = __DIR__ . '/../config.sample.php';
        $cfg = file_exists($configPath) ? require $configPath : require $samplePath;
        $driver = $cfg['db_driver'] ?? (getenv('DB_DRIVER') ?: 'mysql');
        $user = $cfg['db_user'];
        $pass = $cfg['db_pass'];
        if ($driver === 'pgsql') {
            $dsn = sprintf(
                'pgsql:host=%s;port=%s;dbname=%s;sslmode=require',
                $cfg['db_host'],
                $cfg['db_port'],
                $cfg['db_name']
            );
        } else {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
                $cfg['db_host'],
                $cfg['db_port'],
                $cfg['db_name']
            );
        }
    }

    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);

    return $pdo;
}
