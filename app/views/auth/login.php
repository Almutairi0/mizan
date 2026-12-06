<section class="auth-card card">
    <h1>Log in</h1>
    <p class="muted">Track where your money goes, month by month.</p>

    <?php if (!empty($errors['form'])): ?>
        <div class="alert alert-error" role="alert"><?= e($errors['form']) ?></div>
    <?php endif; ?>

    <form id="loginForm" method="post" action="<?= e(url('auth', 'login')) ?>" novalidate>
        <?= csrf_field() ?>
        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="email" required>
            <p class="field-error" id="email-error" aria-live="polite"></p>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="current-password" required>
            <p class="field-error" id="password-error" aria-live="polite"></p>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Log in</button>
    </form>
    <p class="auth-switch">New here? <a href="<?= e(url('auth', 'register')) ?>">Create an account</a></p>
</section>
