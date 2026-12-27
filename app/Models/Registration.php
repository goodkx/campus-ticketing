<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use RuntimeException;

class Registration extends Model
{
    public function find(int $id): ?array
    {
        return $this->db->fetchOne(
            'SELECT r.*, e.title, e.poster, e.poster_thumb, e.start_time, e.end_time, e.registration_deadline, e.status AS event_status,
                    e.capacity, v.name AS venue_name, v.address AS venue_address, c.name AS category_name,
                    u.real_name AS user_name, u.username
             FROM registrations r
             JOIN events e ON e.id = r.event_id
             LEFT JOIN venues v ON v.id = e.venue_id
             LEFT JOIN categories c ON c.id = e.category_id
             JOIN users u ON u.id = r.user_id
             WHERE r.id = ? LIMIT 1',
            [$id]
        );
    }

    public function findForUser(int $id, int $userId): ?array
    {
        $row = $this->find($id);
        if (!$row || (int) $row['user_id'] !== $userId) {
            return null;
        }
        return $row;
    }

    public function findByEventAndUser(int $eventId, int $userId): ?array
    {
        return $this->db->fetchOne(
            'SELECT * FROM registrations WHERE event_id = ? AND user_id = ? LIMIT 1',
            [$eventId, $userId]
        );
    }

    public function forUser(int $userId): array
    {
        return $this->db->fetchAll(
            'SELECT r.*, e.title, e.poster, e.poster_thumb, e.start_time, e.end_time, e.status AS event_status, e.capacity,
                    v.name AS venue_name, c.name AS category_name
             FROM registrations r
             JOIN events e ON e.id = r.event_id
             LEFT JOIN venues v ON v.id = e.venue_id
             LEFT JOIN categories c ON c.id = e.category_id
             WHERE r.user_id = ?
             ORDER BY (r.status = "registered" AND e.end_time > NOW()) DESC, r.registered_at DESC',
            [$userId]
        );
    }

    public function register(int $eventId, int $userId): int
    {
        return $this->db->transaction(function ($db) use ($eventId, $userId) {
            $event = $db->fetchOne('SELECT * FROM events WHERE id = ? FOR UPDATE', [$eventId]);
            if (!$event) {
                throw new RuntimeException('活动不存在。');
            }
            if ($event['status'] !== 'published') {
                throw new RuntimeException('该活动当前不可报名。');
            }
            if (strtotime($event['registration_deadline']) < time()) {
                throw new RuntimeException('报名截止时间已过。');
            }
            $active = (int) $db->fetchValue(
                'SELECT COUNT(*) FROM registrations WHERE event_id = ? AND status IN ("registered", "checked_in")',
                [$eventId]
            );
            $existing = $db->fetchOne('SELECT * FROM registrations WHERE event_id = ? AND user_id = ? LIMIT 1', [$eventId, $userId]);
            if ($existing && in_array($existing['status'], ['registered', 'checked_in'], true)) {
                throw new RuntimeException('你已经报名过该活动。');
            }
            if ($active >= (int) $event['capacity']) {
                throw new RuntimeException('活动名额已满。');
            }
            $code = ticket_code();
            if ($existing) {
                $db->execute(
                    'UPDATE registrations SET ticket_code = ?, status = "registered", registered_at = NOW(), cancelled_at = NULL,
                     checked_in_at = NULL, checked_in_by = NULL, remark = NULL WHERE id = ?',
                    [$code, (int) $existing['id']]
                );
                return (int) $existing['id'];
            }
            return $db->insert(
                'INSERT INTO registrations (event_id, user_id, ticket_code, status, registered_at)
                 VALUES (?, ?, ?, "registered", NOW())',
                [$eventId, $userId, $code]
            );
        });
    }

    public function cancel(int $id, int $userId): void
    {
        $row = $this->findForUser($id, $userId);
        if (!$row) {
            throw new RuntimeException('报名记录不存在。');
        }
        if ($row['status'] !== 'registered') {
            throw new RuntimeException('当前状态不能取消报名。');
        }
        if (strtotime($row['start_time']) <= time()) {
            throw new RuntimeException('活动已开始，不能取消报名。');
        }
        $changed = $this->db->execute(
            'UPDATE registrations SET status = "cancelled", cancelled_at = NOW()
             WHERE id = ? AND status = "registered" AND ticket_code = ?',
            [$id, $row['ticket_code']]
        );
        if ($changed !== 1) {
            throw new RuntimeException('票据状态已变更，取消失败，请刷新后重试。');
        }
    }

    public function checkIn(string $code, int $eventId, int $operatorId): array
    {
        $row = $this->db->fetchOne(
            'SELECT r.*, e.title, e.end_time, e.status AS event_status, u.real_name AS user_name
             FROM registrations r JOIN events e ON e.id = r.event_id JOIN users u ON u.id = r.user_id
             WHERE r.ticket_code = ? AND r.event_id = ? LIMIT 1',
            [$code, $eventId]
        );
        if (!$row) {
            throw new RuntimeException('票号不存在，或不属于当前活动。');
        }
        if ($row['status'] === 'checked_in') {
            throw new RuntimeException('该票已经签到，请勿重复操作。');
        }
        if ($row['status'] !== 'registered') {
            throw new RuntimeException('该票状态不是“已报名”，不能签到。');
        }
        if ($row['event_status'] !== 'published' || strtotime($row['end_time']) <= time()) {
            throw new RuntimeException('活动已结束或未发布，不能签到。');
        }
        $changed = $this->db->execute(
            'UPDATE registrations r JOIN events e ON e.id = r.event_id
             SET r.status = "checked_in", r.checked_in_at = NOW(), r.checked_in_by = ?
             WHERE r.id = ? AND r.status = "registered" AND r.ticket_code = ?
               AND e.organizer_id = ? AND e.status = "published" AND e.end_time > NOW()',
            [$operatorId, (int) $row['id'], $code, $operatorId]
        );
        if ($changed !== 1) {
            throw new RuntimeException('票据已处理或活动状态已变更，请核对签到记录。');
        }
        return $row;
    }

    public function forEvent(int $eventId, string $keyword, string $status, int $limit, int $offset): array
    {
        $where = ['r.event_id = ?'];
        $params = [$eventId];
        if ($keyword !== '') {
            $where[] = '(u.real_name LIKE ? OR u.username LIKE ? OR u.student_no LIKE ? OR r.ticket_code LIKE ?)';
            $like = '%' . $keyword . '%';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }
        if ($status !== '') {
            $where[] = 'r.status = ?';
            $params[] = $status;
        }
        $sqlWhere = implode(' AND ', $where);
        $total = (int) $this->db->fetchValue(
            'SELECT COUNT(*) FROM registrations r JOIN users u ON u.id = r.user_id WHERE ' . $sqlWhere,
            $params
        );
        $params[] = $limit;
        $params[] = $offset;
        $rows = $this->db->fetchAll(
            'SELECT r.*, u.real_name, u.username, u.student_no, u.phone
             FROM registrations r JOIN users u ON u.id = r.user_id
             WHERE ' . $sqlWhere . ' ORDER BY r.registered_at DESC LIMIT ? OFFSET ?',
            $params
        );
        return [$rows, $total];
    }

    public function exportRows(int $eventId): array
    {
        return $this->db->fetchAll(
            'SELECT r.ticket_code, u.real_name, u.username, u.student_no, u.phone,
                    CASE r.status WHEN "registered" THEN "已报名" WHEN "checked_in" THEN "已签到" ELSE "已取消" END AS status_text,
                    r.registered_at, r.checked_in_at
             FROM registrations r JOIN users u ON u.id = r.user_id
             WHERE r.event_id = ? ORDER BY r.registered_at ASC',
            [$eventId]
        );
    }

    public function statsForUser(int $userId): array
    {
        return [
            'total' => (int) $this->db->fetchValue('SELECT COUNT(*) FROM registrations WHERE user_id = ?', [$userId]),
            'active' => (int) $this->db->fetchValue(
                'SELECT COUNT(*) FROM registrations r JOIN events e ON e.id = r.event_id
                 WHERE r.user_id = ? AND r.status = "registered" AND e.status = "published" AND e.end_time > NOW()',
                [$userId]
            ),
            'checked_in' => (int) $this->db->fetchValue(
                'SELECT COUNT(*) FROM registrations WHERE user_id = ? AND status = "checked_in"',
                [$userId]
            ),
        ];
    }

    public function hasFeedback(int $eventId, int $userId): bool
    {
        return (bool) $this->db->fetchValue(
            'SELECT COUNT(*) FROM feedbacks WHERE event_id = ? AND user_id = ?',
            [$eventId, $userId]
        );
    }
}
