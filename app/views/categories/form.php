<div class="page-head">
    <h1><?= $isEdit ? 'Edit category' : 'Add category' ?></h1>
</div>

<section class="card form-card">
    <form id="categoryForm" method="post" action="<?= e(url('categories', $isEdit ? 'update' : 'store')) ?>" novalidate>
        <?= csrf_field() ?>
        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= (int)$cat['id'] ?>">
        <?php endif; ?>

        <div class="field">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="<?= e($cat['name']) ?>" maxlength="60" required>
            <p class="field-error" id="name-error" aria-live="polite"><?= e($errors['name'] ?? '') ?></p>
        </div>

        <fieldset class="field">
            <legend>Type</legend>
            <div class="radio-row">
                <label><input type="radio" name="type" value="expense" <?= $cat['type'] === 'expense' ? 'checked' : '' ?> <?= $typeLocked ? 'disabled' : '' ?>> Expense</label>
                <label><input type="radio" name="type" value="income" <?= $cat['type'] === 'income' ? 'checked' : '' ?> <?= $typeLocked ? 'disabled' : '' ?>> Income</label>
            </div>
            <?php if ($typeLocked): ?>
                <p class="hint">The type can't change because transactions already use this category.</p>
            <?php endif; ?>
            <p class="field-error" id="type-error" aria-live="polite"><?= e($errors['type'] ?? '') ?></p>
        </fieldset>

        <div class="field" id="limit-field">
            <label for="monthly_limit">Monthly budget (<?= e(App::config('app')['currency']) ?>) <span class="muted">(optional, expenses only)</span></label>
            <input type="text" inputmode="decimal" id="monthly_limit" name="monthly_limit"
                   value="<?= e($cat['monthly_limit'] ?? '') ?>" placeholder="e.g. 1500">
            <p class="field-error" id="monthly_limit-error" aria-live="polite"><?= e($errors['monthly_limit'] ?? '') ?></p>
        </div>

        <div class="form-actions">
            <a href="<?= e(url('categories')) ?>" class="btn btn-ghost">Cancel</a>
            <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Save changes' : 'Add category' ?></button>
        </div>
    </form>
</section>
