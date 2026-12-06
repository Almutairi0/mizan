<?php
/**
 * User model: accounts and authentication data.
 */
class User
{
    public static function findByEmail(string $email): ?array
    {
        $st = Database::connection()->prepare('SELECT * FROM users WHERE email = ?');
        $st->execute([strtolower($email)]);
        return $st->fetch() ?: null;
    }

    /** Create the account and give it a starter set of categories. Returns the new user row. */
    public static function create(string $name, string $email, string $password): array
    {
        $db = Database::connection();
        $db->beginTransaction();
        try {
            $st = $db->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
            $st->execute([$name, strtolower($email), password_hash($password, PASSWORD_DEFAULT)]);
            $id = (int)$db->lastInsertId();
            Category::createDefaults($id);
            $db->commit();
        } catch (Throwable $e) {
            $db->rollBack();
            throw $e;
        }
        return ['id' => $id, 'name' => $name, 'email' => strtolower($email)];
    }
}
