<section class="auth-card card">
    <h1>Create account</h1>
    <p class="muted">Starter categories are added for you automatically.</p>

    <form id="registerForm" method="post" action="<?= e(url('auth', 'register')) ?>" novalidate>
        <?= csrf_field() ?>
        <div class="field">
            <label for="name">Full name</label>
            <input type="text" id="name" name="name" value="<?= e($old['name']) ?>" maxlength="100" autocomplete="name" required>
            <p class="field-error" id="name-error" aria-live="polite"><?= e($errors['name'] ?? '') ?></p>
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($old['email']) ?>" autocomplete="email" required>
            <p class="field-error" id="email-error" aria-live="polite"><?= e($errors['email'] ?? '') ?></p>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="new-password" aria-describedby="password-hint" required>
            <p class="hint" id="password-hint">At least 8 characters, with letters and numbers.</p>
            <p class="field-error" id="password-error" aria-live="polite"><?= e($errors['password'] ?? '') ?></p>
        </div>
        <div class="field">
            <label for="password_confirm">Confirm password</label>
            <input type="password" id="password_confirm" name="password_confirm" autocomplete="new-password" required>
            <p class="field-error" id="password_confirm-error" aria-live="polite"><?= e($errors['password_confirm'] ?? '') ?></p>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Create account</button>
    </form>
    <p class="auth-switch">Already have an account? <a href="<?= e(url('auth', 'login')) ?>">Log in</a></p>
</section>
