<?php
$income   = array_filter($categories, fn($c) => $c['type'] === 'income');
$expenses = array_filter($categories, fn($c) => $c['type'] === 'expense');
?>
<div class="page-head">
    <h1><?= $isEdit ? 'Edit transaction' : 'Add transaction' ?></h1>
</div>

<section class="card form-card">
    <form id="transactionForm" method="post"
          action="<?= e(url('transactions', $isEdit ? 'update' : 'store')) ?>" novalidate>
        <?= csrf_field() ?>
        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= (int)$txn['id'] ?>">
        <?php endif; ?>

        <div class="field">
            <label for="amount">Amount (<?= e(App::config('app')['currency']) ?>)</label>
            <input type="text" inputmode="decimal" id="amount" name="amount" value="<?= e($txn['amount']) ?>" placeholder="0.00" required>
            <p class="field-error" id="amount-error" aria-live="polite"><?= e($errors['amount'] ?? '') ?></p>
        </div>

        <div class="field">
            <label for="category_id">Category</label>
            <select id="category_id" name="category_id" required>
                <option value="">Choose a category</option>
                <optgroup label="Expense">
                    <?php foreach ($expenses as $c): ?>
                        <option value="<?= (int)$c['id'] ?>" <?= (int)$txn['category_id'] === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                    <?php endforeach; ?>
                </optgroup>
                <optgroup label="Income">
                    <?php foreach ($income as $c): ?>
                        <option value="<?= (int)$c['id'] ?>" <?= (int)$txn['category_id'] === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                    <?php endforeach; ?>
                </optgroup>
            </select>
            <p class="field-error" id="category_id-error" aria-live="polite"><?= e($errors['category_id'] ?? '') ?></p>
        </div>

        <div class="field">
            <label for="txn_date">Date</label>
            <input type="date" id="txn_date" name="txn_date" value="<?= e($txn['txn_date']) ?>" max="<?= date('Y-m-d') ?>" required>
            <p class="field-error" id="txn_date-error" aria-live="polite"><?= e($errors['txn_date'] ?? '') ?></p>
        </div>

        <div class="field">
            <label for="description">Description <span class="muted">(optional)</span></label>
            <input type="text" id="description" name="description" value="<?= e($txn['description']) ?>" maxlength="255">
            <p class="field-error" id="description-error" aria-live="polite"><?= e($errors['description'] ?? '') ?></p>
        </div>

        <div class="form-actions">
            <a href="<?= e(url('transactions')) ?>" class="btn btn-ghost">Cancel</a>
            <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Save changes' : 'Add transaction' ?></button>
        </div>
    </form>
</section>
