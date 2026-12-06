<?php
/**
 * Base controller: rendering views, redirects, auth checks, CSRF and flash messages.
 */
abstract class Controller
{
    /** Render a view inside the main layout. */
    protected function render(string $view, array $data = [], string $title = ''): void
    {
        $data['pageTitle'] = $title;
        $data['user']      = Auth::user();
        $data['flash']     = Flash::pull();
        extract($data, EXTR_SKIP);

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/' . $view . '.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    protected function redirect(string $page, string $action = 'index', array $params = []): never
    {
        header('Location: ' . url($page, $action, $params));
        exit;
    }

    protected function requireLogin(): int
    {
        if (!Auth::check()) {
            Flash::set('info', 'Please log in to continue.');
            $this->redirect('auth', 'login');
        }
        return Auth::id();
    }

    /** Reject anything that is not a POST with a valid CSRF token. */
    protected function requirePost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }
        if (!Csrf::valid($_POST['_token'] ?? '')) {
            http_response_code(419);
            exit('Your session expired. Go back, refresh the page and try again.');
        }
    }

    protected function input(string $key): string
    {
        return trim((string)($_POST[$key] ?? ''));
    }
}
