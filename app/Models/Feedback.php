<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Feedback extends Model
{
    public function create(int $eventId, int $userId, int $rating, string $content): int
    {
        return $this->db->insert(
            'INSERT INTO feedbacks (event_id, user_id, rating, content, created_at)
             VALUES (?, ?, ?, ?, NOW())',
            [$eventId, $userId, $rating, $content]
        );
    }

    public function forEvent(int $eventId): array
    {
        return $this->db->fetchAll(
            'SELECT f.*, u.real_name FROM feedbacks f JOIN users u ON u.id = f.user_id
             WHERE f.event_id = ? ORDER BY f.created_at DESC',
            [$eventId]
        );
    }

    public function average(int $eventId): float
    {
        return round((float) $this->db->fetchValue(
            'SELECT AVG(rating) FROM feedbacks WHERE event_id = ?',
            [$eventId]
        ), 1);
    }
}
