<?php

// Ensure writable /tmp directories on Vercel's read-only filesystem
foreach (['/tmp/views', '/tmp/cache', '/tmp/sessions'] as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

$_ENV['VIEW_COMPILED_PATH'] ??= '/tmp/views';
$_SERVER['VIEW_COMPILED_PATH'] ??= '/tmp/views';

require __DIR__ . '/../public/index.php';
