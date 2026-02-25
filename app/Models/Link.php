<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Link extends Model
{
    private const ALLOWED_FIELDS = ['title', 'url', 'icon', 'is_active'];

    public function findByUserId(int $userId, bool $activeOnly = false): array
    {
        $sql = 'SELECT * FROM links WHERE user_id = ?';
        if ($activeOnly) {
            $sql .= ' AND is_active = 1';
        }
        $sql .= ' ORDER BY sort_order ASC, id ASC';

        return $this->queryAll($sql, [$userId]);
    }

    public function findById(int $id): ?array
    {
        return $this->queryOne('SELECT * FROM links WHERE id = ? LIMIT 1', [$id]);
    }

    public function create(int $userId, string $title, string $url, string $icon = 'link'): int
    {
        $nextOrder = (int)$this->scalar(
            'SELECT COALESCE(MAX(sort_order), 0) + 1 FROM links WHERE user_id = ?',
            [$userId]
        );

        return $this->insert(
            'INSERT INTO links (user_id, title, url, icon, sort_order) VALUES (?, ?, ?, ?, ?)',
            [$userId, $title, $url, $icon, $nextOrder]
        );
    }

    public function update(int $id, int $userId, array $data): bool
    {
        return $this->updateWhitelisted(
            'links',
            $data,
            self::ALLOWED_FIELDS,
            'id = ? AND user_id = ?',
            [$id, $userId]
        );
    }

    public function delete(int $id, int $userId): bool
    {
        return $this->exec('DELETE FROM links WHERE id = ? AND user_id = ?', [$id, $userId]) > 0;
    }

    public function reorder(int $userId, array $orderedIds): void
    {
        $stmt = $this->db->prepare('UPDATE links SET sort_order = ? WHERE id = ? AND user_id = ?');

        foreach ($orderedIds as $order => $id) {
            $stmt->execute([$order, (int)$id, $userId]);
        }
    }

    public function toggleActive(int $id, int $userId): bool
    {
        return $this->exec(
            'UPDATE links SET is_active = NOT is_active WHERE id = ? AND user_id = ?',
            [$id, $userId]
        ) > 0;
    }

    public function recordClick(int $linkId, string $ip = '', string $userAgent = ''): void
    {
        $ipHash = hash('sha256', $ip ?: ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'));
        $ua     = substr($userAgent ?: ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 500);

        $this->exec('UPDATE links SET click_count = click_count + 1 WHERE id = ?', [$linkId]);
        $this->exec(
            'INSERT INTO link_clicks (link_id, ip_hash, user_agent) VALUES (?, ?, ?)',
            [$linkId, $ipHash, $ua]
        );
    }

    public function totalClicksByUser(int $userId): int
    {
        return (int)$this->scalar(
            'SELECT COALESCE(SUM(click_count), 0) FROM links WHERE user_id = ?',
            [$userId]
        );
    }

    public function countByUserId(int $userId): int
    {
        return (int)$this->scalar(
            'SELECT COUNT(*) FROM links WHERE user_id = ?',
            [$userId]
        );
    }
}
