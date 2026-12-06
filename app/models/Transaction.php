<?php
/**
 * Transaction model: the application's main resource.
 * The type (income or expense) comes from the joined category.
 */
class Transaction
{
    /**
     * List a user's transactions with optional filters:
     * month (YYYY-MM), type, category_id, q (search text).
     */
    public static function search(int $userId, array $f): array
    {
        $sql = 'SELECT t.*, c.name AS category_name, c.type
                  FROM transactions t
                  JOIN categories c ON c.id = t.category_id
                 WHERE t.user_id = ?';
        $params = [$userId];

        if (!empty($f['month'])) {
            $sql .= ' AND t.txn_date BETWEEN ? AND LAST_DAY(?)';
            $params[] = $f['month'] . '-01';
            $params[] = $f['month'] . '-01';
        }
        if (in_array($f['type'] ?? '', ['income', 'expense'], true)) {
            $sql .= ' AND c.type = ?';
            $params[] = $f['type'];
        }
        if (!empty($f['category_id'])) {
            $sql .= ' AND t.category_id = ?';
            $params[] = (int)$f['category_id'];
        }
        if (($f['q'] ?? '') !== '') {
            $sql .= ' AND t.description LIKE ?';
            $params[] = '%' . addcslashes($f['q'], '%_\\') . '%';
        }
        $sql .= ' ORDER BY t.txn_date DESC, t.id DESC';

        $st = Database::connection()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public static function recent(int $userId, int $limit = 5): array
    {
        $st = Database::connection()->prepare(
            'SELECT t.*, c.name AS category_name, c.type
               FROM transactions t JOIN categories c ON c.id = t.category_id
              WHERE t.user_id = ?
              ORDER BY t.txn_date DESC, t.id DESC
              LIMIT ' . (int)$limit
        );
        $st->execute([$userId]);
        return $st->fetchAll();
    }

    public static function find(int $id, int $userId): ?array
    {
        $st = Database::connection()->prepare('SELECT * FROM transactions WHERE id = ? AND user_id = ?');
        $st->execute([$id, $userId]);
        return $st->fetch() ?: null;
    }

    public static function create(int $userId, array $d): int
    {
        $db = Database::connection();
        $st = $db->prepare(
            'INSERT INTO transactions (user_id, category_id, amount, description, txn_date) VALUES (?, ?, ?, ?, ?)'
        );
        $st->execute([$userId, $d['category_id'], $d['amount'], $d['description'], $d['txn_date']]);
        return (int)$db->lastInsertId();
    }

    public static function update(int $id, int $userId, array $d): void
    {
        $st = Database::connection()->prepare(
            'UPDATE transactions SET category_id = ?, amount = ?, description = ?, txn_date = ?
              WHERE id = ? AND user_id = ?'
        );
        $st->execute([$d['category_id'], $d['amount'], $d['description'], $d['txn_date'], $id, $userId]);
    }

    public static function delete(int $id, int $userId): bool
    {
        $st = Database::connection()->prepare('DELETE FROM transactions WHERE id = ? AND user_id = ?');
        $st->execute([$id, $userId]);
        return $st->rowCount() === 1;
    }

    /** Income and expense totals for one month. */
    public static function monthTotals(int $userId, string $month): array
    {
        $st = Database::connection()->prepare(
            "SELECT COALESCE(SUM(CASE WHEN c.type = 'income'  THEN t.amount END), 0) AS income,
                    COALESCE(SUM(CASE WHEN c.type = 'expense' THEN t.amount END), 0) AS expense
               FROM transactions t JOIN categories c ON c.id = t.category_id
              WHERE t.user_id = ? AND t.txn_date BETWEEN ? AND LAST_DAY(?)"
        );
        $st->execute([$userId, "$month-01", "$month-01"]);
        $r = $st->fetch();
        return ['income' => (float)$r['income'], 'expense' => (float)$r['expense']];
    }

    /** Spending per expense category for one month, with the category budget. */
    public static function spendingByCategory(int $userId, string $month): array
    {
        $st = Database::connection()->prepare(
            "SELECT c.id, c.name, c.monthly_limit, COALESCE(SUM(t.amount), 0) AS spent
               FROM categories c
               LEFT JOIN transactions t
                      ON t.category_id = c.id AND t.txn_date BETWEEN ? AND LAST_DAY(?)
              WHERE c.user_id = ? AND c.type = 'expense'
              GROUP BY c.id
             HAVING spent > 0 OR c.monthly_limit IS NOT NULL
              ORDER BY spent DESC, c.name"
        );
        $st->execute(["$month-01", "$month-01", $userId]);
        return $st->fetchAll();
    }

    /**
     * Server-side validation (mirrors the JavaScript checks in validation.js).
     * Returns [cleanData, errors].
     */
    public static function validate(array $in, int $userId): array
    {
        $errors = [];
        $amount = trim($in['amount'] ?? '');
        $date   = trim($in['txn_date'] ?? '');
        $catId  = (int)($in['category_id'] ?? 0);
        $desc   = trim($in['description'] ?? '');

        if (!preg_match('/^\d{1,10}(\.\d{1,2})?$/', $amount) || (float)$amount <= 0) {
            $errors['amount'] = 'Enter an amount greater than 0 with at most 2 decimals.';
        }
        $d = DateTime::createFromFormat('!Y-m-d', $date);
        if (!$d || $d->format('Y-m-d') !== $date) {
            $errors['txn_date'] = 'Enter a valid date.';
        } elseif ($date > date('Y-m-d')) {
            $errors['txn_date'] = 'The date cannot be in the future.';
        }
        if (!Category::find($catId, $userId)) {
            $errors['category_id'] = 'Choose one of your categories.';
        }
        if (mb_strlen($desc) > 255) {
            $errors['description'] = 'Description must be 255 characters or fewer.';
        }

        $data = ['amount' => $amount, 'txn_date' => $date, 'category_id' => $catId, 'description' => $desc];
        return [$data, $errors];
    }
}
