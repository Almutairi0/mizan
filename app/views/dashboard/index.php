<?php
$balance  = $totals['income'] - $totals['expense'];
$monthLbl = DateTime::createFromFormat('!Y-m', $month)->format('F Y');
?>
<div class="page-head">
    <div>
        <h1>Dashboard</h1>
        <p class="muted">Overview for <?= e($monthLbl) ?></p>
    </div>
    <form method="get" action="index.php" class="inline-form">
        <input type="hidden" name="page" value="dashboard">
        <label for="month" class="sr-only">Month</label>
        <input type="month" id="month" name="month" value="<?= e($month) ?>" onchange="this.form.submit()">
        <noscript><button class="btn" type="submit">Show</button></noscript>
    </form>
</div>

<section class="stats" aria-label="Monthly totals">
    <div class="stat card">
        <p class="stat-label">Income</p>
        <p class="stat-value positive"><?= money($totals['income']) ?></p>
    </div>
    <div class="stat card">
        <p class="stat-label">Expenses</p>
        <p class="stat-value negative"><?= money($totals['expense']) ?></p>
    </div>
    <div class="stat card">
        <p class="stat-label">Balance</p>
        <p class="stat-value <?= $balance >= 0 ? 'positive' : 'negative' ?>"><?= money($balance) ?></p>
    </div>
</section>

<div class="grid-2">
    <section class="card">
        <div class="card-head">
            <h2>Budgets</h2>
            <a href="<?= e(url('categories')) ?>">Manage</a>
        </div>
        <?php if (!$spending): ?>
            <p class="empty">No spending this month yet.</p>
        <?php else: ?>
            <ul class="budget-list">
                <?php foreach ($spending as $row):
                    $limit = $row['monthly_limit'] !== null ? (float)$row['monthly_limit'] : null;
                    $spent = (float)$row['spent'];
                    $pct   = $limit ? min(100, round($spent / $limit * 100)) : 0;
                    $state = $limit === null ? 'none' : ($spent > $limit ? 'over' : ($pct >= 80 ? 'warn' : 'ok'));
                ?>
                <li>
                    <div class="budget-row">
                        <span><?= e($row['name']) ?></span>
                        <span class="muted">
                            <?= money($spent) ?><?= $limit !== null ? ' of ' . money($limit) : '' ?>
                        </span>
                    </div>
                    <?php if ($limit !== null): ?>
                        <div class="bar bar-<?= $state ?>" role="progressbar" aria-label="<?= e($row['name']) ?> budget used"
                             aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= $pct ?>">
                            <span style="width: <?= $pct ?>%"></span>
                        </div>
                        <?php if ($state === 'over'): ?>
                            <p class="over-text">Over budget by <?= money($spent - $limit) ?></p>
                        <?php endif; ?>
                    <?php endif; ?>
                </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <section class="card">
        <div class="card-head">
            <h2>Recent transactions</h2>
            <a href="<?= e(url('transactions', 'create')) ?>" class="btn btn-primary btn-small">+ Add</a>
        </div>
        <?php if (!$recent): ?>
            <p class="empty">Nothing here yet. <a href="<?= e(url('transactions', 'create')) ?>">Add your first transaction</a>.</p>
        <?php else: ?>
            <ul class="recent-list">
                <?php foreach ($recent as $t): ?>
                <li>
                    <div>
                        <strong><?= e($t['description'] !== '' ? $t['description'] : $t['category_name']) ?></strong>
                        <span class="muted small"><?= e($t['category_name']) ?> &middot; <?= e(date('j M', strtotime($t['txn_date']))) ?></span>
                    </div>
                    <span class="<?= $t['type'] === 'income' ? 'positive' : 'negative' ?>">
                        <?= $t['type'] === 'income' ? '+' : '&minus;' ?><?= money((float)$t['amount']) ?>
                    </span>
                </li>
                <?php endforeach; ?>
            </ul>
            <a href="<?= e(url('transactions')) ?>" class="see-all">See all transactions &rarr;</a>
        <?php endif; ?>
    </section>
</div>
