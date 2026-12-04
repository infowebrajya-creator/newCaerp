<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Ensure writable /tmp storage directories on Vercel's read-only filesystem
$tmpStorage = '/tmp/storage';
foreach ([
    $tmpStorage.'/framework/views',
    $tmpStorage.'/framework/cache/data',
    $tmpStorage.'/framework/sessions',
    $tmpStorage.'/logs',
] as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

$_ENV['VIEW_COMPILED_PATH'] ??= $tmpStorage.'/framework/views';
$_SERVER['VIEW_COMPILED_PATH'] ??= $tmpStorage.'/framework/views';

require __DIR__.'/../vendor/autoload.php';

/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->useStoragePath($tmpStorage);

$app->handleRequest(Request::capture());
