<?php
/**
 * Small support classes and helper functions shared by controllers and views.
 */

class Auth
{
    public static function login(array $user): void
    {
        session_regenerate_id(true); // prevent session fixation
        $_SESSION['user'] = ['id' => (int)$user['id'], 'name' => $user['name'], 'email' => $user['email']];
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
    }

    public static function check(): bool { return isset($_SESSION['user']); }
    public static function id(): int     { return (int)($_SESSION['user']['id'] ?? 0); }
    public static function user(): ?array { return $_SESSION['user'] ?? null; }
}

class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['_token'])) {
            $_SESSION['_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_token'];
    }

    public static function valid(string $token): bool
    {
        return !empty($_SESSION['_token']) && hash_equals($_SESSION['_token'], $token);
    }
}

class Flash
{
    public static function set(string $type, string $message): void
    {
        $_SESSION['_flash'] = ['type' => $type, 'message' => $message];
    }

    public static function pull(): ?array
    {
        $f = $_SESSION['_flash'] ?? null;
        unset($_SESSION['_flash']);
        return $f;
    }
}

/** Escape output for HTML. */
function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/** Build an internal link: index.php?page=...&action=... */
function url(string $page, string $action = 'index', array $params = []): string
{
    $query = ['page' => $page];
    if ($action !== 'index') {
        $query['action'] = $action;
    }
    return 'index.php?' . http_build_query($query + $params);
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(Csrf::token()) . '">';
}

function money(float $amount): string
{
    return number_format($amount, 2) . ' ' . e(App::config('app')['currency'] ?? 'SAR');
}

/** Validate a YYYY-MM string, falling back to the current month. */
function valid_month(?string $month): string
{
    return ($month && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) ? $month : date('Y-m');
}
