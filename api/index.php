<?php

declare(strict_types=1);

// Prepare writable /tmp directories for Vercel's read-only serverless filesystem.
foreach ([
    '/tmp/storage/app/public',
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
    '/tmp/bootstrap/cache',
    '/tmp/views',
    '/tmp/cache',
    '/tmp/sessions',
    '/tmp/logs',
] as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

$envGet = static function (string $key): string {
    $val = getenv($key);
    if ($val !== false && $val !== '') {
        return (string) $val;
    }

    return (string) ($_ENV[$key] ?? $_SERVER[$key] ?? '');
};

$dbConnection = $envGet('DB_CONNECTION');
$dbHost = $envGet('DB_HOST');
$dbUrl = $envGet('DB_URL') ?: $envGet('DATABASE_URL');

// Map DATABASE_URL -> DB_URL if only DATABASE_URL is configured (e.g. Railway)
if ($envGet('DB_URL') === '' && $dbUrl !== '') {
    putenv("DB_URL={$dbUrl}");
    $_ENV['DB_URL'] = $dbUrl;
    $_SERVER['DB_URL'] = $dbUrl;
}

$hasExternalDb = $dbHost !== '' || $dbUrl !== '' || ($dbConnection !== '' && $dbConnection !== 'sqlite');

if ($hasExternalDb) {
    if ($dbConnection === '') {
        putenv('DB_CONNECTION=mysql');
        $_ENV['DB_CONNECTION'] = 'mysql';
        $_SERVER['DB_CONNECTION'] = 'mysql';
    }
} else {
    // Only fall back to bundled SQLite snapshot when no external DB is configured
    $bundledSqlite = __DIR__ . '/../database/database.sqlite';
    $tmpSqlite = '/tmp/database.sqlite';
    if (is_file($bundledSqlite) && !is_file($tmpSqlite)) {
        @copy($bundledSqlite, $tmpSqlite);
    }
    foreach (['DB_CONNECTION' => 'sqlite', 'DB_DATABASE' => $tmpSqlite] as $k => $v) {
        putenv("{$k}={$v}");
        $_ENV[$k] = $v;
        $_SERVER[$k] = $v;
    }
}

// Forward Vercel requests to Laravel's front controller.
require __DIR__ . '/../public/index.php';
