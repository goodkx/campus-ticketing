<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Event extends Model
{
    public function find(int $id): ?array
    {
        return $this->db->fetchOne(
            'SELECT e.*, c.name AS category_name, c.color AS category_color, v.name AS venue_name, v.address AS venue_address,
                    u.real_name AS organizer_name, u.username AS organizer_username,
                    COALESCE(s.registered_count, 0) AS registered_count, COALESCE(s.checked_in_count, 0) AS checked_in_count
             FROM events e
             LEFT JOIN categories c ON c.id = e.category_id
             LEFT JOIN venues v ON v.id = e.venue_id
             LEFT JOIN users u ON u.id = e.organizer_id
             LEFT JOIN v_event_stats s ON s.id = e.id
             WHERE e.id = ? LIMIT 1',
            [$id]
        );
    }

    public function published(array $filters, int $limit, int $offset): array
    {
        [$where, $params] = $this->publicWhere($filters);
        $params[] = $limit;
        $params[] = $offset;
        return $this->db->fetchAll(
            'SELECT e.*, c.name AS category_name, c.color AS category_color, v.name AS venue_name,
                    COALESCE(s.registered_count, 0) AS registered_count, COALESCE(s.checked_in_count, 0) AS checked_in_count
             FROM events e
             LEFT JOIN categories c ON c.id = e.category_id
             LEFT JOIN venues v ON v.id = e.venue_id
             LEFT JOIN v_event_stats s ON s.id = e.id
             WHERE ' . $where . '
             ORDER BY (e.start_time > NOW() AND e.registration_deadline >= NOW()
                       AND COALESCE(s.registered_count, 0) < e.capacity) DESC,
                      (e.start_time < NOW()),
                      CASE WHEN e.start_time >= NOW() THEN e.start_time END ASC,
                      e.start_time DESC, e.id DESC
             LIMIT ? OFFSET ?',
            $params
        );
    }

    public function countPublished(array $filters): int
    {
        [$where, $params] = $this->publicWhere($filters);
        return (int) $this->db->fetchValue(
            'SELECT COUNT(*) FROM events e WHERE ' . $where,
            $params
        );
    }

    public function forOrganizer(int $organizerId, string $keyword, string $status, int $limit, int $offset): array
    {
        $where = ['e.organizer_id = ?'];
        $params = [$organizerId];
        if ($keyword !== '') {
            $where[] = '(e.title LIKE ? OR e.description LIKE ?)';
            $params[] = '%' . $keyword . '%';
            $params[] = '%' . $keyword . '%';
        }
        if ($status !== '') {
            $where[] = 'e.status = ?';
            $params[] = $status;
        }
        $sqlWhere = implode(' AND ', $where);
        $total = (int) $this->db->fetchValue('SELECT COUNT(*) FROM events e WHERE ' . $sqlWhere, $params);
        $params[] = $limit;
        $params[] = $offset;
        $rows = $this->db->fetchAll(
            'SELECT e.*, c.name AS category_name, v.name AS venue_name,
                    COALESCE(s.registered_count, 0) AS registered_count
             FROM events e
             LEFT JOIN categories c ON c.id = e.category_id
             LEFT JOIN venues v ON v.id = e.venue_id
             LEFT JOIN v_event_stats s ON s.id = e.id
             WHERE ' . $sqlWhere . '
             ORDER BY e.created_at DESC LIMIT ? OFFSET ?',
            $params
        );
        return [$rows, $total];
    }

    public function create(array $data): int
    {
        return $this->db->insert(
            'INSERT INTO events
             (title, category_id, venue_id, organizer_id, description, poster, poster_thumb, start_time, end_time,
              registration_deadline, capacity, status, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())',
            [
                $data['title'],
                $data['category_id'],
                $data['venue_id'],
                $data['organizer_id'],
                $data['description'],
                $data['poster'] ?: null,
                $data['poster_thumb'] ?: null,
                $data['start_time'],
                $data['end_time'],
                $data['registration_deadline'],
                $data['capacity'],
                $data['status'] ?? 'draft',
            ]
        );
    }

    public function update(int $id, array $data): void
    {
        $this->db->execute(
            'UPDATE events SET title = ?, category_id = ?, venue_id = ?, description = ?, poster = ?, poster_thumb = ?,
             start_time = ?, end_time = ?, registration_deadline = ?, capacity = ?, updated_at = NOW()
             WHERE id = ?',
            [
                $data['title'],
                $data['category_id'],
                $data['venue_id'],
                $data['description'],
                $data['poster'] ?: null,
                $data['poster_thumb'] ?: null,
                $data['start_time'],
                $data['end_time'],
                $data['registration_deadline'],
                $data['capacity'],
                $id,
            ]
        );
    }

    public function updateStatus(int $id, string $status, ?int $reviewerId = null, string $reason = ''): void
    {
        $this->db->execute(
            'UPDATE events SET status = ?, reviewed_by = ?, reviewed_at = NOW(), reject_reason = ?, updated_at = NOW() WHERE id = ?',
            [$status, $reviewerId, $reason ?: null, $id]
        );
    }

    public function delete(int $id): void
    {
        $count = (int) $this->db->fetchValue('SELECT COUNT(*) FROM registrations WHERE event_id = ?', [$id]);
        if ($count > 0) {
            throw new \RuntimeException('该活动已有报名记录，不能直接删除，请改为关闭活动。');
        }
        $this->db->execute('DELETE FROM events WHERE id = ?', [$id]);
    }

    public function adminList(string $keyword, string $status, int $limit, int $offset): array
    {
        $where = [];
        $params = [];
        if ($keyword !== '') {
            $where[] = '(e.title LIKE ? OR u.real_name LIKE ?)';
            $params[] = '%' . $keyword . '%';
            $params[] = '%' . $keyword . '%';
        }
        if ($status !== '') {
            $where[] = 'e.status = ?';
            $params[] = $status;
        }
        $sqlWhere = $where ? ' WHERE ' . implode(' AND ', $where) : '';
        $total = (int) $this->db->fetchValue(
            'SELECT COUNT(*) FROM events e LEFT JOIN users u ON u.id = e.organizer_id' . $sqlWhere,
            $params
        );
        $params[] = $limit;
        $params[] = $offset;
        $rows = $this->db->fetchAll(
            'SELECT e.*, c.name AS category_name, v.name AS venue_name, u.real_name AS organizer_name,
                    COALESCE(s.registered_count, 0) AS registered_count
             FROM events e
             LEFT JOIN categories c ON c.id = e.category_id
             LEFT JOIN venues v ON v.id = e.venue_id
             LEFT JOIN users u ON u.id = e.organizer_id
             LEFT JOIN v_event_stats s ON s.id = e.id' . $sqlWhere . '
             ORDER BY e.created_at DESC LIMIT ? OFFSET ?',
            $params
        );
        return [$rows, $total];
    }

    public function counts(): array
    {
        return [
            'total' => (int) $this->db->fetchValue('SELECT COUNT(*) FROM events'),
            'published' => (int) $this->db->fetchValue("SELECT COUNT(*) FROM events WHERE status = 'published'"),
            'pending' => (int) $this->db->fetchValue("SELECT COUNT(*) FROM events WHERE status = 'pending'"),
            'closed' => (int) $this->db->fetchValue("SELECT COUNT(*) FROM events WHERE status = 'closed'"),
        ];
    }

    public function byCategory(): array
    {
        return $this->db->fetchAll(
            'SELECT c.name, COUNT(e.id) AS total
             FROM categories c LEFT JOIN events e ON e.category_id = c.id AND e.status = "published"
             GROUP BY c.id, c.name ORDER BY total DESC'
        );
    }

    public function monthlyRegistrations(int $months = 6): array
    {
        return $this->db->fetchAll(
            "SELECT DATE_FORMAT(r.registered_at, '%Y-%m') AS month, COUNT(*) AS total
             FROM registrations r
             WHERE r.registered_at >= DATE_SUB(CURDATE(), INTERVAL ? MONTH)
             GROUP BY DATE_FORMAT(r.registered_at, '%Y-%m') ORDER BY month ASC",
            [$months]
        );
    }

    public function recommended(int $userId, int $limit = 3): array
    {
        $rows = $this->db->fetchAll(
            'SELECT DISTINCT e.*, c.name AS category_name, c.color AS category_color, v.name AS venue_name,
                    COALESCE(s.registered_count, 0) AS registered_count
             FROM events e
             LEFT JOIN categories c ON c.id = e.category_id
             LEFT JOIN venues v ON v.id = e.venue_id
             LEFT JOIN v_event_stats s ON s.id = e.id
             WHERE e.status = "published" AND e.start_time > NOW()
               AND e.registration_deadline >= NOW() AND COALESCE(s.registered_count, 0) < e.capacity
               AND e.category_id IN (
                   SELECT e2.category_id FROM registrations r2
                   JOIN events e2 ON e2.id = r2.event_id
                   WHERE r2.user_id = ? AND r2.status IN ("registered", "checked_in")
               )
               AND e.id NOT IN (
                   SELECT r3.event_id FROM registrations r3 WHERE r3.user_id = ? AND r3.status IN ("registered", "checked_in")
               )
             ORDER BY e.start_time ASC LIMIT ?',
            [$userId, $userId, $limit]
        );
        if ($rows) {
            return $rows;
        }
        return $this->db->fetchAll(
            'SELECT e.*, c.name AS category_name, c.color AS category_color, v.name AS venue_name,
                    COALESCE(s.registered_count, 0) AS registered_count
             FROM events e
             LEFT JOIN categories c ON c.id = e.category_id
             LEFT JOIN venues v ON v.id = e.venue_id
             LEFT JOIN v_event_stats s ON s.id = e.id
             WHERE e.status = "published" AND e.start_time > NOW()
               AND e.registration_deadline >= NOW() AND COALESCE(s.registered_count, 0) < e.capacity
             ORDER BY e.start_time ASC LIMIT ?',
            [$limit]
        );
    }

    private function publicWhere(array $filters): array
    {
        $where = ['e.status = "published"'];
        $params = [];
        if (!empty($filters['keyword'])) {
            $where[] = '(e.title LIKE ? OR e.description LIKE ?)';
            $params[] = '%' . $filters['keyword'] . '%';
            $params[] = '%' . $filters['keyword'] . '%';
        }
        if (!empty($filters['category_id'])) {
            $where[] = 'e.category_id = ?';
            $params[] = (int) $filters['category_id'];
        }
        if (!empty($filters['upcoming'])) {
            $where[] = 'e.start_time >= NOW()';
        }
        return [implode(' AND ', $where), $params];
    }
}
