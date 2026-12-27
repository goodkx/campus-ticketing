<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Venue extends Model
{
    public function all(bool $onlyActive = false): array
    {
        $sql = 'SELECT v.*, (SELECT COUNT(*) FROM events e WHERE e.venue_id = v.id) AS event_count
                FROM venues v';
        if ($onlyActive) {
            $sql .= ' WHERE v.status = 1';
        }
        $sql .= ' ORDER BY v.id ASC';
        return $this->db->fetchAll($sql);
    }

    public function find(int $id): ?array
    {
        return $this->db->fetchOne('SELECT * FROM venues WHERE id = ? LIMIT 1', [$id]);
    }

    public function create(string $name, string $address, int $capacity): int
    {
        return $this->db->insert(
            'INSERT INTO venues (name, address, capacity, status) VALUES (?, ?, ?, 1)',
            [$name, $address, $capacity]
        );
    }

    public function update(int $id, string $name, string $address, int $capacity, int $status): void
    {
        $this->db->execute(
            'UPDATE venues SET name = ?, address = ?, capacity = ?, status = ? WHERE id = ?',
            [$name, $address, $capacity, $status, $id]
        );
    }

    public function delete(int $id): void
    {
        $count = (int) $this->db->fetchValue('SELECT COUNT(*) FROM events WHERE venue_id = ?', [$id]);
        if ($count > 0) {
            throw new \RuntimeException('该场地已被活动使用，不能直接删除。');
        }
        $this->db->execute('DELETE FROM venues WHERE id = ?', [$id]);
    }
}
