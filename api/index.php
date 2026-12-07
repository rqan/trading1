<?php

// Ensure storage and cache directories exist in /tmp for Vercel Serverless
if (isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL']) || getenv('VERCEL')) {
    $storageDirs = [
        '/tmp/storage/framework/views',
        '/tmp/storage/framework/cache/data',
        '/tmp/storage/framework/sessions',
        '/tmp/storage/logs',
        '/tmp/storage/app/public',
        '/tmp/storage/app/private',
        '/tmp/cache',
    ];

    foreach ($storageDirs as $dir) {
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
    }

    putenv('APP_SERVICES_CACHE=/tmp/cache/services.php');
    putenv('APP_PACKAGES_CACHE=/tmp/cache/packages.php');
    putenv('APP_CONFIG_CACHE=/tmp/cache/config.php');
    putenv('APP_ROUTES_CACHE=/tmp/cache/routes.php');
    putenv('APP_EVENTS_CACHE=/tmp/cache/events.php');

    $_ENV['APP_SERVICES_CACHE'] = '/tmp/cache/services.php';
    $_ENV['APP_PACKAGES_CACHE'] = '/tmp/cache/packages.php';
    $_ENV['APP_CONFIG_CACHE'] = '/tmp/cache/config.php';
    $_ENV['APP_ROUTES_CACHE'] = '/tmp/cache/routes.php';
    $_ENV['APP_EVENTS_CACHE'] = '/tmp/cache/events.php';

    $_SERVER['APP_SERVICES_CACHE'] = '/tmp/cache/services.php';
    $_SERVER['APP_PACKAGES_CACHE'] = '/tmp/cache/packages.php';
    $_SERVER['APP_CONFIG_CACHE'] = '/tmp/cache/config.php';
    $_SERVER['APP_ROUTES_CACHE'] = '/tmp/cache/routes.php';
    $_SERVER['APP_EVENTS_CACHE'] = '/tmp/cache/events.php';
}

require __DIR__.'/../public/index.php';
