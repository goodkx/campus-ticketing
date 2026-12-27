<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class User extends Model
{
    public function find(int $id): ?array
    {
        return $this->db->fetchOne('SELECT * FROM users WHERE id = ? LIMIT 1', [$id]);
    }

    public function findByLogin(string $login): ?array
    {
        return $this->db->fetchOne(
            'SELECT * FROM users WHERE username = ? OR student_no = ? LIMIT 1',
            [$login, $login]
        );
    }

    public function create(array $data): int
    {
        return $this->db->insert(
            'INSERT INTO users (username, password_hash, real_name, student_no, phone, email, role, status, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, 1, NOW(), NOW())',
            [
                $data['username'],
                password_hash($data['password'], PASSWORD_DEFAULT),
                $data['real_name'],
                $data['student_no'] ?: null,
                $data['phone'] ?: null,
                $data['email'] ?: null,
                $data['role'] ?? 'student',
            ]
        );
    }

    public function updateProfile(int $id, array $data): void
    {
        $this->db->execute(
            'UPDATE users SET real_name = ?, student_no = ?, phone = ?, email = ?, updated_at = NOW() WHERE id = ?',
            [$data['real_name'], $data['student_no'] ?: null, $data['phone'] ?: null, $data['email'] ?: null, $id]
        );
    }

    public function updateAvatar(int $id, string $avatar): void
    {
        $this->db->execute('UPDATE users SET avatar = ?, updated_at = NOW() WHERE id = ?', [$avatar, $id]);
    }

    public function updatePassword(int $id, string $password): void
    {
        $this->db->execute(
            'UPDATE users SET password_hash = ?, updated_at = NOW() WHERE id = ?',
            [password_hash($password, PASSWORD_DEFAULT), $id]
        );
    }

    public function paginate(string $keyword, string $role, int $limit, int $offset): array
    {
        $where = [];
        $params = [];
        if ($keyword !== '') {
            $where[] = '(username LIKE ? OR real_name LIKE ? OR student_no LIKE ?)';
            $like = '%' . $keyword . '%';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }
        if ($role !== '') {
            $where[] = 'role = ?';
            $params[] = $role;
        }
        $sqlWhere = $where ? ' WHERE ' . implode(' AND ', $where) : '';
        $total = (int) $this->db->fetchValue('SELECT COUNT(*) FROM users' . $sqlWhere, $params);
        $params[] = $limit;
        $params[] = $offset;
        $rows = $this->db->fetchAll(
            'SELECT id, username, real_name, student_no, phone, email, role, status, last_login_at, created_at
             FROM users' . $sqlWhere . ' ORDER BY id DESC LIMIT ? OFFSET ?',
            $params
        );
        return [$rows, $total];
    }

    public function setRole(int $id, string $role): void
    {
        $this->db->execute('UPDATE users SET role = ?, updated_at = NOW() WHERE id = ?', [$role, $id]);
    }

    public function toggleStatus(int $id): void
    {
        $this->db->execute('UPDATE users SET status = IF(status = 1, 0, 1), updated_at = NOW() WHERE id = ?', [$id]);
    }

    public function countByRole(): array
    {
        $rows = $this->db->fetchAll('SELECT role, COUNT(*) AS total FROM users GROUP BY role');
        $result = ['student' => 0, 'organizer' => 0, 'admin' => 0];
        foreach ($rows as $row) {
            $result[$row['role']] = (int) $row['total'];
        }
        return $result;
    }
}
