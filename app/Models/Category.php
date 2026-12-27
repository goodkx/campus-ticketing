<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Category extends Model
{
    public function all(bool $onlyActive = false): array
    {
        $sql = 'SELECT c.*, (SELECT COUNT(*) FROM events e WHERE e.category_id = c.id) AS event_count
                FROM categories c';
        if ($onlyActive) {
            $sql .= ' WHERE c.status = 1';
        }
        $sql .= ' ORDER BY c.sort_order ASC, c.id ASC';
        return $this->db->fetchAll($sql);
    }

    public function find(int $id): ?array
    {
        return $this->db->fetchOne('SELECT * FROM categories WHERE id = ? LIMIT 1', [$id]);
    }

    public function create(string $name, string $color, int $sort): int
    {
        return $this->db->insert(
            'INSERT INTO categories (name, color, sort_order, status) VALUES (?, ?, ?, 1)',
            [$name, $color, $sort]
        );
    }

    public function update(int $id, string $name, string $color, int $sort, int $status): void
    {
        $this->db->execute(
            'UPDATE categories SET name = ?, color = ?, sort_order = ?, status = ? WHERE id = ?',
            [$name, $color, $sort, $status, $id]
        );
    }

    public function delete(int $id): void
    {
        $count = (int) $this->db->fetchValue('SELECT COUNT(*) FROM events WHERE category_id = ?', [$id]);
        if ($count > 0) {
            throw new \RuntimeException('该分类下还有活动，不能直接删除。');
        }
        $this->db->execute('DELETE FROM categories WHERE id = ?', [$id]);
    }
}
