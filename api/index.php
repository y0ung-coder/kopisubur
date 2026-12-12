<?php

// Ensure writable /tmp directories exist on Vercel's read-only serverless filesystem.
if (! is_dir('/tmp/views')) {
    mkdir('/tmp/views', 0755, true);
}

// Copy the pre-seeded SQLite database into /tmp on cold start when using SQLite on Vercel.
$dbConnection = getenv('DB_CONNECTION') ?: ($_ENV['DB_CONNECTION'] ?? null);
$dbDatabase = getenv('DB_DATABASE') ?: ($_ENV['DB_DATABASE'] ?? null);

if ($dbConnection === 'sqlite' && $dbDatabase === '/tmp/database.sqlite' && ! file_exists('/tmp/database.sqlite')) {
    $seedDb = __DIR__ . '/../database/database.sqlite';
    if (file_exists($seedDb)) {
        copy($seedDb, '/tmp/database.sqlite');
    } else {
        touch('/tmp/database.sqlite');
    }
}

// Forward Vercel requests to Laravel's standard front controller.
require __DIR__ . '/../public/index.php';
