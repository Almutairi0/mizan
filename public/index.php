<?php
/**
 * Mizan front controller. Every request enters here.
 * URL format: index.php?page=transactions&action=edit&id=3
 */
declare(strict_types=1);

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => !empty($_SERVER['HTTPS']),
]);
session_start();

// Basic security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: same-origin');

$appDir = dirname(__DIR__) . '/app';
require $appDir . '/core/support.php';

// Autoload core classes, models and controllers by class name.
spl_autoload_register(function (string $class) use ($appDir): void {
    foreach (['core', 'models', 'controllers'] as $dir) {
        $file = "$appDir/$dir/$class.php";
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

App::run();
