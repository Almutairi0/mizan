<section class="card empty error-page">
    <p class="error-code"><?= (int)$code ?></p>
    <h1><?= e($pageTitle) ?></h1>
    <p><?= e($message) ?></p>
    <a href="<?= e(url('dashboard')) ?>" class="btn btn-primary">Go to dashboard</a>
</section>
