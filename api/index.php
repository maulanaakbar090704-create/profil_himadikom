<?php

/**
 * Vercel Serverless Function Bridge for Laravel
 */

// 1. Prepare writable directories in /tmp for Vercel Serverless environment
$tmpStorage = '/tmp/storage';
$dirs = [
    $tmpStorage.'/framework/views',
    $tmpStorage.'/framework/cache/data',
    $tmpStorage.'/framework/sessions',
    $tmpStorage.'/logs',
    $tmpStorage.'/bootstrap/cache',
];

foreach ($dirs as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

// 2. Setup SQLite database in /tmp (copy existing database if present)
$sqliteSource = __DIR__.'/../database/database.sqlite';
$sqliteTarget = '/tmp/database.sqlite';

if (! file_exists($sqliteTarget) && file_exists($sqliteSource)) {
    @copy($sqliteSource, $sqliteTarget);
} elseif (! file_exists($sqliteTarget)) {
    @touch($sqliteTarget);
}

// 3. Set serverless environment variables
if (! getenv('APP_KEY')) {
    $defaultKey = 'base64:eVY3DHbyS2vuYqM2y8WtUMCmcGfleN6Zor27JlhHQCY=';
    putenv('APP_KEY='.$defaultKey);
    $_ENV['APP_KEY'] = $defaultKey;
    $_SERVER['APP_KEY'] = $defaultKey;
}

putenv('APP_DEBUG=true');
$_ENV['APP_DEBUG'] = 'true';
$_SERVER['APP_DEBUG'] = 'true';

if (! getenv('APP_ENV')) {
    putenv('APP_ENV=production');
    $_ENV['APP_ENV'] = 'production';
    $_SERVER['APP_ENV'] = 'production';
}

putenv('APP_MAINTENANCE_DRIVER=file');
putenv('LARAVEL_STORAGE_PATH='.$tmpStorage);
putenv('DB_CONNECTION=sqlite');
putenv('DB_DATABASE='.$sqliteTarget);
putenv('VIEW_COMPILED_PATH='.$tmpStorage.'/framework/views');
putenv('CACHE_STORE=array');
putenv('SESSION_DRIVER=cookie');
putenv('LOG_CHANNEL=stderr');
putenv('APP_SERVICES_CACHE='.$tmpStorage.'/bootstrap/cache/services.php');
putenv('APP_PACKAGES_CACHE='.$tmpStorage.'/bootstrap/cache/packages.php');
putenv('APP_CONFIG_CACHE='.$tmpStorage.'/bootstrap/cache/config.php');
putenv('APP_ROUTES_CACHE='.$tmpStorage.'/bootstrap/cache/routes.php');
putenv('APP_EVENTS_CACHE='.$tmpStorage.'/bootstrap/cache/events.php');

// Also populate $_ENV and $_SERVER for instant access
$_ENV['APP_MAINTENANCE_DRIVER'] = 'file';
$_SERVER['APP_MAINTENANCE_DRIVER'] = 'file';
$_ENV['LARAVEL_STORAGE_PATH'] = $tmpStorage;
$_SERVER['LARAVEL_STORAGE_PATH'] = $tmpStorage;
$_ENV['DB_CONNECTION'] = 'sqlite';
$_ENV['DB_DATABASE'] = $sqliteTarget;
$_ENV['VIEW_COMPILED_PATH'] = $tmpStorage.'/framework/views';
$_ENV['CACHE_STORE'] = 'array';
$_ENV['SESSION_DRIVER'] = 'cookie';
$_ENV['LOG_CHANNEL'] = 'stderr';
if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
    $_SERVER['HTTPS'] = 'on';
}
$_SERVER['VERCEL'] = '1';

// 4. Forward execution to Laravel's public entry point
require __DIR__.'/../public/index.php';
