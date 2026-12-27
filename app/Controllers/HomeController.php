<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Cache;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Pagination;
use App\Core\View;
use App\Models\Announcement;
use App\Models\Category;
use App\Models\Event;

class HomeController extends Controller
{
    public function index(): void
    {
        $eventModel = new Event();
        $categoryModel = new Category();

        $filters = [
            'keyword' => trim((string) $this->query('keyword', '')),
            'category_id' => (int) $this->query('category_id', 0),
            'upcoming' => $this->query('upcoming', '') === '1',
        ];
        $page = max(1, (int) $this->query('page', 1));
        $perPage = 4;
        $total = $eventModel->countPublished($filters);
        $pagination = Pagination::make($total, $perPage, $page);
        $fragment = ($_SERVER['HTTP_X_TICKET_FRAGMENT'] ?? '') === 'discover';
        $firstPage = !$fragment && !array_filter($filters) && $pagination['offset'] === 0;
        $events = $eventModel->published($filters, $firstPage ? 8 : $perPage, $pagination['offset']);
        $discovery = [
            'events' => array_slice($events, 0, $perPage),
            'categories' => $categoryModel->all(true),
            'filters' => $filters,
            'pagination' => $pagination,
        ];
        header('Vary: X-Ticket-Fragment');
        if ($fragment) {
            header('X-Ticket-Fragment: discover');
            View::partial('home/discover', $discovery);
            return;
        }

        $stats = Cache::get('home_stats', 60);
        if (!is_array($stats)) {
            $db = Database::instance();
            $stats = [
                'events' => (int) $db->fetchValue("SELECT COUNT(*) FROM events WHERE status = 'published'"),
                'registrations' => (int) $db->fetchValue('SELECT COUNT(*) FROM registrations WHERE status IN ("registered", "checked_in")'),
                'students' => (int) $db->fetchValue("SELECT COUNT(*) FROM users WHERE role = 'student'"),
                'checked_in' => (int) $db->fetchValue("SELECT COUNT(*) FROM registrations WHERE status = 'checked_in'"),
            ];
            Cache::put('home_stats', $stats, 60);
        }

        $this->view('home/index', [
            'featured' => $firstPage ? $events : $eventModel->published([], 8, 0),
            'discovery' => $discovery,
            'announcements' => (new Announcement())->published(3),
            'filters' => $filters,
            'stats' => $stats,
        ]);
    }

    public function announcements(): void
    {
        $page = max(1, (int) $this->query('page', 1));
        $perPage = 6;
        $model = new Announcement();
        [$rows, $total] = $model->all($perPage, ($page - 1) * $perPage);
        $this->view('home/announcements', [
            'announcements' => $rows,
            'pagination' => Pagination::make($total, $perPage, $page),
        ]);
    }

    public function announcement(string $id): void
    {
        $model = new Announcement();
        $announcement = $model->find((int) $id);
        if (!$announcement) {
            $this->notFound('公告不存在或已下线。');
        }
        $this->view('home/announcement', ['announcement' => $announcement]);
    }
}
