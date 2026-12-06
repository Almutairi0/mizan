<?php
/**
 * Front controller logic: loads config, maps ?page=...&action=... to a
 * controller method, and handles errors.
 */
class App
{
    private static array $config = [];

    /** page => controller class */
    private const ROUTES = [
        'auth'         => 'AuthController',
        'dashboard'    => 'DashboardController',
        'transactions' => 'TransactionController',
        'categories'   => 'CategoryController',
    ];

    public static function config(string $key): array
    {
        return self::$config[$key] ?? [];
    }

    public static function run(): void
    {
        self::$config = require __DIR__ . '/../config/config.php';

        $page   = $_GET['page']   ?? 'dashboard';
        $action = $_GET['action'] ?? 'index';

        $class = self::ROUTES[$page] ?? null;
        // Only public methods declared on the controller itself are reachable.
        if ($class === null || !preg_match('/^[a-z]+$/', $action) || !self::isAction($class, $action)) {
            http_response_code(404);
            (new ErrorController())->notFound();
            return;
        }

        try {
            (new $class())->$action();
        } catch (PDOException $e) {
            error_log($e->getMessage());
            http_response_code(500);
            (new ErrorController())->serverError('The database is not reachable. Check app/config/config.php and that MySQL is running.');
        }
    }

    private static function isAction(string $class, string $action): bool
    {
        if (!method_exists($class, $action)) {
            return false;
        }
        $m = new ReflectionMethod($class, $action);
        return $m->isPublic() && !$m->isStatic() && $m->getDeclaringClass()->getName() === $class;
    }
}
