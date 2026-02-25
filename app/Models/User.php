<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class User extends Model
{
    public function findById(int $id): ?array
    {
        return $this->queryOne(
            'SELECT * FROM users WHERE id = ? AND is_active = 1 LIMIT 1',
            [$id]
        );
    }

    public function findByEmail(string $email): ?array
    {
        return $this->queryOne(
            'SELECT * FROM users WHERE email = ? LIMIT 1',
            [self::normalise($email)]
        );
    }

    public function findByUsername(string $username): ?array
    {
        return $this->queryOne(
            'SELECT * FROM users WHERE username = ? AND is_active = 1 LIMIT 1',
            [self::normalise($username)]
        );
    }

    public function create(string $username, string $email, string $password): int
    {
        $userId = $this->insert(
            'INSERT INTO users (username, email, password) VALUES (?, ?, ?)',
            [
                self::normalise($username),
                self::normalise($email),
                password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]),
            ]
        );

        (new Profile())->create($userId, $username);

        return $userId;
    }

    public function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    public function usernameExists(string $username): bool
    {
        return $this->exists(
            'SELECT 1 FROM users WHERE username = ? LIMIT 1',
            [self::normalise($username)]
        );
    }

    public function emailExists(string $email): bool
    {
        return $this->exists(
            'SELECT 1 FROM users WHERE email = ? LIMIT 1',
            [self::normalise($email)]
        );
    }

    public function recordLoginAttempt(string $email, string $ip = ''): void
    {
        $ipHash = hash('sha256', $ip ?: ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'));
        $this->exec(
            'INSERT INTO login_attempts (ip_hash, email) VALUES (?, ?)',
            [$ipHash, self::normalise($email)]
        );
    }

    public function isRateLimited(string $email, string $ip = '', int $maxAttempts = 10): bool
    {
        $ipHash = hash('sha256', $ip ?: ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'));
        $count  = (int)$this->scalar(
            'SELECT COUNT(*) FROM login_attempts
             WHERE (ip_hash = ? OR email = ?) AND attempted_at > DATE_SUB(NOW(), INTERVAL 15 MINUTE)',
            [$ipHash, self::normalise($email)]
        );
        return $count >= $maxAttempts;
    }

    /**
     * Clean login attempts older than 24 hours (housekeeping).
     */
    public function cleanOldAttempts(): int
    {
        return $this->exec(
            'DELETE FROM login_attempts WHERE attempted_at < DATE_SUB(NOW(), INTERVAL 24 HOUR)'
        );
    }

    private static function normalise(string $value): string
    {
        return strtolower(trim($value));
    }
}
