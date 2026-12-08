<?php $app = App::config('app'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="Mizan helps you track income and expenses, set monthly budgets per category and see your balance each month.">
    <title><?= e(($pageTitle ? $pageTitle . ' · ' : '') . $app['name']) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%230f766e'/%3E%3Ctext x='16' y='22' font-size='18' text-anchor='middle' fill='white' font-family='sans-serif'%3EM%3C/text%3E%3C/svg%3E">
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= e(url('dashboard')) ?>">
            <span class="brand-mark" aria-hidden="true">M</span>
            <span><?= e($app['name']) ?></span>
        </a>
        <?php if ($user): ?>
            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="main-nav">
                <span class="sr-only">Menu</span><span class="bars" aria-hidden="true"></span>
            </button>
            <nav id="main-nav" class="main-nav" aria-label="Main">
                <?php $current = $_GET['page'] ?? 'dashboard'; ?>
                <a href="<?= e(url('dashboard')) ?>" <?= $current === 'dashboard' ? 'aria-current="page"' : '' ?>>Dashboard</a>
                <a href="<?= e(url('transactions')) ?>" <?= $current === 'transactions' ? 'aria-current="page"' : '' ?>>Transactions</a>
                <a href="<?= e(url('categories')) ?>" <?= $current === 'categories' ? 'aria-current="page"' : '' ?>>Categories</a>
                <form method="post" action="<?= e(url('auth', 'logout')) ?>" class="logout-form">
                    <?= csrf_field() ?>
                    <button type="submit" class="link-button">Log out <span class="muted">(<?= e($user['name']) ?>)</span></button>
                </form>
            </nav>
        <?php endif; ?>
    </div>
</header>
<main id="main" class="container">
<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
<?php endif; ?>
