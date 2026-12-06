<div class="page-head">
    <h1>Categories</h1>
    <a href="<?= e(url('categories', 'create')) ?>" class="btn btn-primary">+ Add category</a>
</div>

<div class="card table-card">
    <table class="data-table">
        <caption class="sr-only">Categories</caption>
        <thead>
            <tr>
                <th scope="col">Name</th>
                <th scope="col">Type</th>
                <th scope="col" class="num">Monthly budget</th>
                <th scope="col" class="num">Transactions</th>
                <th scope="col"><span class="sr-only">Actions</span></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($categories as $c): ?>
            <tr>
                <td data-label="Name"><?= e($c['name']) ?></td>
                <td data-label="Type"><span class="tag tag-<?= e($c['type']) ?>"><?= e(ucfirst($c['type'])) ?></span></td>
                <td data-label="Budget" class="num"><?= $c['monthly_limit'] !== null ? money((float)$c['monthly_limit']) : '<span class="muted">—</span>' ?></td>
                <td data-label="Transactions" class="num"><?= (int)$c['txn_count'] ?></td>
                <td class="actions">
                    <a href="<?= e(url('categories', 'edit', ['id' => $c['id']])) ?>" class="btn btn-small">Edit</a>
                    <form method="post" action="<?= e(url('categories', 'delete')) ?>" data-confirm="Delete the &quot;<?= e($c['name']) ?>&quot; category?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                        <button type="submit" class="btn btn-small btn-danger" <?= $c['txn_count'] > 0 ? 'disabled title="In use by transactions"' : '' ?>>Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
