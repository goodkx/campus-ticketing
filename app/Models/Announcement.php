<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Announcement extends Model
{
    public function published(int $limit = 5): array
    {
        return $this->db->fetchAll(
            'SELECT a.*, u.real_name AS admin_name FROM announcements a
             LEFT JOIN users u ON u.id = a.admin_id
             WHERE a.status = 1 ORDER BY a.created_at DESC LIMIT ?',
            [$limit]
        );
    }

    public function find(int $id): ?array
    {
        return $this->db->fetchOne(
            'SELECT a.*, u.real_name AS admin_name FROM announcements a
             LEFT JOIN users u ON u.id = a.admin_id
             WHERE a.id = ? AND a.status = 1 LIMIT 1',
            [$id]
        );
    }

    public function all(int $limit, int $offset): array
    {
        $total = (int) $this->db->fetchValue('SELECT COUNT(*) FROM announcements');
        $rows = $this->db->fetchAll(
            'SELECT a.*, u.real_name AS admin_name FROM announcements a
             LEFT JOIN users u ON u.id = a.admin_id
             ORDER BY a.created_at DESC LIMIT ? OFFSET ?',
            [$limit, $offset]
        );
        return [$rows, $total];
    }

    public function create(string $title, string $content, int $adminId): int
    {
        return $this->db->insert(
            'INSERT INTO announcements (title, content, admin_id, status, created_at, updated_at)
             VALUES (?, ?, ?, 1, NOW(), NOW())',
            [$title, $content, $adminId]
        );
    }

    public function delete(int $id): void
    {
        $this->db->execute('DELETE FROM announcements WHERE id = ?', [$id]);
    }
}
