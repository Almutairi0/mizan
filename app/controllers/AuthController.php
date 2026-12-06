<?php
/**
 * Login, registration and logout.
 */
class AuthController extends Controller
{
    public function index(): void
    {
        $this->redirect('auth', 'login');
    }

    public function login(): void
    {
        if (Auth::check()) {
            $this->redirect('dashboard');
        }
        $errors = [];
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->requirePost();
            $email    = $this->input('email');
            $password = (string)($_POST['password'] ?? '');

            $user = filter_var($email, FILTER_VALIDATE_EMAIL) ? User::findByEmail($email) : null;
            if ($user && password_verify($password, $user['password_hash'])) {
                Auth::login($user);
                Flash::set('success', 'Welcome back, ' . $user['name'] . '.');
                $this->redirect('dashboard');
            }
            // Same message for unknown email and wrong password (no account enumeration).
            $errors['form'] = 'Incorrect email or password.';
        }

        $this->render('auth/login', compact('errors', 'email'), 'Log in');
    }

    public function register(): void
    {
        if (Auth::check()) {
            $this->redirect('dashboard');
        }
        $errors = [];
        $old = ['name' => '', 'email' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->requirePost();
            $old = ['name' => $this->input('name'), 'email' => $this->input('email')];
            $password = (string)($_POST['password'] ?? '');
            $confirm  = (string)($_POST['password_confirm'] ?? '');

            if ($old['name'] === '' || mb_strlen($old['name']) > 100) {
                $errors['name'] = 'Enter your name (up to 100 characters).';
            }
            if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Enter a valid email address.';
            } elseif (User::findByEmail($old['email'])) {
                $errors['email'] = 'An account with this email already exists.';
            }
            if (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
                $errors['password'] = 'Use at least 8 characters with letters and numbers.';
            }
            if ($password !== $confirm) {
                $errors['password_confirm'] = 'Passwords do not match.';
            }

            if (!$errors) {
                $user = User::create($old['name'], $old['email'], $password);
                Auth::login($user);
                Flash::set('success', 'Your account is ready. We added some starter categories for you.');
                $this->redirect('dashboard');
            }
        }

        $this->render('auth/register', compact('errors', 'old'), 'Create account');
    }

    public function logout(): void
    {
        $this->requirePost();
        Auth::logout();
        Flash::set('info', 'You have been logged out.');
        $this->redirect('auth', 'login');
    }
}
