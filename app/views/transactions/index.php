<?php
$income = $expense = 0.0;
foreach ($transactions as $t) {
    $t['type'] === 'income' ? $income += $t['amount'] : $expense += $t['amount'];
}
?>
<div class="page-head">
    <h1>Transactions</h1>
    <a href="<?= e(url('transactions', 'create')) ?>" class="btn btn-primary">+ Add transaction</a>
</div>

<form method="get" action="index.php" class="filters card" aria-label="Filter transactions">
    <input type="hidden" name="page" value="transactions">
    <div class="field">
        <label for="f-month">Month</label>
        <input type="month" id="f-month" name="month" value="<?= e($filters['month']) ?>">
    </div>
    <div class="field">
        <label for="f-type">Type</label>
        <select id="f-type" name="type">
            <option value="">All</option>
            <option value="income"  <?= $filters['type'] === 'income' ? 'selected' : '' ?>>Income</option>
            <option value="expense" <?= $filters['type'] === 'expense' ? 'selected' : '' ?>>Expense</option>
        </select>
    </div>
    <div class="field">
        <label for="f-cat">Category</label>
        <select id="f-cat" name="category_id">
            <option value="0">All</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= (int)$c['id'] ?>" <?= $filters['category_id'] === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="field">
        <label for="f-q">Search</label>
        <input type="search" id="f-q" name="q" value="<?= e($filters['q']) ?>" placeholder="Description">
    </div>
    <div class="filter-actions">
        <button type="submit" class="btn">Apply</button>
        <a href="<?= e(url('transactions', 'index', ['month' => ''])) ?>" class="btn btn-ghost">All months</a>
    </div>
</form>

<?php if (!$transactions): ?>
    <div class="card empty">
        <p>No transactions match these filters.</p>
        <a href="<?= e(url('transactions', 'create')) ?>" class="btn btn-primary">Add a transaction</a>
    </div>
<?php else: ?>
<div class="card table-card">
    <table class="data-table">
        <caption class="sr-only">Transactions</caption>
        <thead>
            <tr>
                <th scope="col">Date</th>
                <th scope="col">Description</th>
                <th scope="col">Category</th>
                <th scope="col" class="num">Amount</th>
                <th scope="col"><span class="sr-only">Actions</span></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($transactions as $t): ?>
            <tr>
                <td data-label="Date"><?= e(date('j M Y', strtotime($t['txn_date']))) ?></td>
                <td data-label="Description"><?= $t['description'] !== '' ? e($t['description']) : '<span class="muted">—</span>' ?></td>
                <td data-label="Category"><span class="tag tag-<?= e($t['type']) ?>"><?= e($t['category_name']) ?></span></td>
                <td data-label="Amount" class="num <?= $t['type'] === 'income' ? 'positive' : 'negative' ?>">
                    <?= $t['type'] === 'income' ? '+' : '&minus;' ?><?= money((float)$t['amount']) ?>
                </td>
                <td class="actions">
                    <a href="<?= e(url('transactions', 'edit', ['id' => $t['id']])) ?>" class="btn btn-small">Edit</a>
                    <form method="post" action="<?= e(url('transactions', 'delete')) ?>" data-confirm="Delete this transaction?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
                        <button type="submit" class="btn btn-small btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3"><?= count($transactions) ?> transaction(s) &middot; In <span class="positive"><?= money($income) ?></span> &middot; Out <span class="negative"><?= money($expense) ?></span></td>
                <td class="num"><strong><?= money($income - $expense) ?></strong></td>
                <td></td>
            </tr>
        </tfoot>
    </table>
</div>
<?php endif; ?>
