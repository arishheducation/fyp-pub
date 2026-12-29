<?php

declare(strict_types=1);

// Prepare writable /tmp directories for Vercel's read-only serverless filesystem.
foreach ([
    '/tmp/storage/app/public',
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
    '/tmp/views',
    '/tmp/cache',
    '/tmp/sessions',
    '/tmp/logs',
] as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

// Default to bundled SQLite snapshot copied to /tmp when no external DB_HOST is configured.
$dbHost = getenv('DB_HOST') ?: ($_ENV['DB_HOST'] ?? $_SERVER['DB_HOST'] ?? '');
if ($dbHost === '') {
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
