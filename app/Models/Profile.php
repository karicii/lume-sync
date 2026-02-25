<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Profile extends Model
{
    private const ALLOWED_FIELDS = ['display_name', 'bio', 'avatar_url', 'theme'];

    public function create(int $userId, string $displayName = ''): void
    {
        $this->exec(
            'INSERT INTO profiles (user_id, display_name) VALUES (?, ?)',
            [$userId, $displayName]
        );
    }

    public function findByUserId(int $userId): ?array
    {
        return $this->queryOne(
            'SELECT * FROM profiles WHERE user_id = ? LIMIT 1',
            [$userId]
        );
    }

    public function update(int $userId, array $data): bool
    {
        return $this->updateWhitelisted(
            'profiles',
            $data,
            self::ALLOWED_FIELDS,
            'user_id = ?',
            [$userId]
        );
    }
}
