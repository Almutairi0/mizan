<?php
/**
 * Category model. Every query is scoped to the owning user.
 */
class Category
{
    private const DEFAULTS = [
        ['Salary', 'income', null],
        ['Other income', 'income', null],
        ['Food & Groceries', 'expense', 1500],
        ['Transport', 'expense', 600],
        ['Rent', 'expense', null],
        ['Utilities', 'expense', 400],
        ['Entertainment', 'expense', 300],
    ];

    public static function createDefaults(int $userId): void
    {
        foreach (self::DEFAULTS as [$name, $type, $limit]) {
            self::create($userId, $name, $type, $limit);
        }
    }

    /** All categories with how many transactions use each one. */
    public static function allForUser(int $userId): array
    {
        $st = Database::connection()->prepare(
            'SELECT c.*, COUNT(t.id) AS txn_count
               FROM categories c
               LEFT JOIN transactions t ON t.category_id = c.id
              WHERE c.user_id = ?
              GROUP BY c.id
              ORDER BY c.type DESC, c.name'
        );
        $st->execute([$userId]);
        return $st->fetchAll();
    }

    public static function find(int $id, int $userId): ?array
    {
        $st = Database::connection()->prepare('SELECT * FROM categories WHERE id = ? AND user_id = ?');
        $st->execute([$id, $userId]);
        return $st->fetch() ?: null;
    }

    public static function existsByName(int $userId, string $name, string $type, int $exceptId = 0): bool
    {
        $st = Database::connection()->prepare(
            'SELECT 1 FROM categories WHERE user_id = ? AND name = ? AND type = ? AND id <> ?'
        );
        $st->execute([$userId, $name, $type, $exceptId]);
        return (bool)$st->fetchColumn();
    }

    public static function create(int $userId, string $name, string $type, ?float $limit): int
    {
        $db = Database::connection();
        $st = $db->prepare('INSERT INTO categories (user_id, name, type, monthly_limit) VALUES (?, ?, ?, ?)');
        $st->execute([$userId, $name, $type, $type === 'expense' ? $limit : null]);
        return (int)$db->lastInsertId();
    }

    public static function update(int $id, int $userId, string $name, string $type, ?float $limit): void
    {
        $st = Database::connection()->prepare(
            'UPDATE categories SET name = ?, type = ?, monthly_limit = ? WHERE id = ? AND user_id = ?'
        );
        $st->execute([$name, $type, $type === 'expense' ? $limit : null, $id, $userId]);
    }

    public static function delete(int $id, int $userId): void
    {
        $st = Database::connection()->prepare('DELETE FROM categories WHERE id = ? AND user_id = ?');
        $st->execute([$id, $userId]);
    }

    public static function transactionCount(int $id): int
    {
        $st = Database::connection()->prepare('SELECT COUNT(*) FROM transactions WHERE category_id = ?');
        $st->execute([$id]);
        return (int)$st->fetchColumn();
    }

    /**
     * Server-side validation shared by create and update.
     * Returns [cleanData, errors].
     */
    public static function validate(array $in, int $userId, int $exceptId = 0): array
    {
        $errors = [];
        $name  = trim($in['name'] ?? '');
        $type  = $in['type'] ?? '';
        $limit = trim($in['monthly_limit'] ?? '');

        if ($name === '' || mb_strlen($name) > 60) {
            $errors['name'] = 'Name is required (up to 60 characters).';
        }
        if (!in_array($type, ['income', 'expense'], true)) {
            $errors['type'] = 'Choose income or expense.';
        }
        if ($limit !== '' && (!is_numeric($limit) || (float)$limit <= 0 || (float)$limit > 9999999999)) {
            $errors['monthly_limit'] = 'Budget must be a positive number, or left empty.';
        }
        if (!$errors && self::existsByName($userId, $name, $type, $exceptId)) {
            $errors['name'] = 'You already have a category with this name.';
        }

        $data = ['name' => $name, 'type' => $type, 'monthly_limit' => $limit === '' ? null : round((float)$limit, 2)];
        return [$data, $errors];
    }
}
