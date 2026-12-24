<?php

// Bootstrap writable /tmp directories for Vercel's read-only serverless filesystem
$tmpDirs = [
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
    '/tmp/bootstrap/cache',
];

foreach ($tmpDirs as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

// Copy pre-seeded SQLite snapshot into writable /tmp on cold start
$seedDb = __DIR__ . '/../database/vercel-seed.sqlite';
$tmpDb = '/tmp/database.sqlite';
if (! file_exists($tmpDb) && file_exists($seedDb)) {
    @copy($seedDb, $tmpDb);
}

// Provide a deterministic fallback APP_KEY if not configured in Vercel dashboard
if (! getenv('APP_KEY') && empty($_ENV['APP_KEY']) && empty($_SERVER['APP_KEY'])) {
    $fallbackKey = 'base64:WTVvZWxTaWFoYWFuUG9ydGZvbGlvTGFyYXZlbDIwMjY=';
    putenv("APP_KEY={$fallbackKey}");
    $_ENV['APP_KEY'] = $fallbackKey;
    $_SERVER['APP_KEY'] = $fallbackKey;
}

// Forward Vercel request to Laravel's standard front controller
require __DIR__ . '/../public/index.php';
