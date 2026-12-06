<?php
/**
 * Application settings.
 * Defaults match a fresh XAMPP install (user "root", empty password).
 * Environment variables override them, which is handy for testing.
 */
return [
    'db' => [
        'host'    => getenv('DB_HOST') ?: '127.0.0.1',
        'port'    => getenv('DB_PORT') ?: '3306',
        'name'    => getenv('DB_NAME') ?: 'budget_tracker',
        'user'    => getenv('DB_USER') ?: 'root',
        'pass'    => getenv('DB_PASS') !== false ? getenv('DB_PASS') : '',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'name'     => 'Mizan',
        'tagline'  => 'Personal budget & expense tracker',
        'currency' => 'SAR',
    ],
];
