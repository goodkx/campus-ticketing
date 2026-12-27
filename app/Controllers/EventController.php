<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Pagination;
use App\Models\Category;
use App\Models\Event;
use App\Models\Feedback;
use App\Models\Registration;

class EventController extends Controller
{
    public function index(): void
    {
        $model = new Event();
        $filters = [
            'keyword' => trim((string) $this->query('keyword', '')),
            'category_id' => (int) $this->query('category_id', 0),
            'upcoming' => $this->query('upcoming', '') === '1',
        ];
        $page = max(1, (int) $this->query('page', 1));
        $perPage = (int) config('app.per_page', 8);
        $total = $model->countPublished($filters);
        $pagination = Pagination::make($total, $perPage, $page);
        $events = $model->published($filters, $pagination['per_page'], $pagination['offset']);
        $this->view('events/index', [
            'events' => $events,
            'categories' => (new Category())->all(true),
            'filters' => $filters,
            'pagination' => $pagination,
        ]);
    }

    public function show(string $id): void
    {
        $model = new Event();
        $event = $model->find((int) $id);
        if (!$event) {
            $this->notFound('活动不存在。');
        }
        $isOwner = Auth::check() && Auth::id() === (int) $event['organizer_id'];
        $isAdmin = Auth::check() && Auth::is('admin');
        if ($event['status'] !== 'published' && !$isOwner && !$isAdmin) {
            $this->notFound('活动尚未发布。');
        }

        Database::instance()->execute('UPDATE events SET view_count = view_count + 1 WHERE id = ?', [(int) $event['id']]);

        $registration = null;
        $hasFeedback = false;
        if (Auth::check()) {
            $registration = (new Registration())->findByEventAndUser((int) $event['id'], Auth::id());
            $hasFeedback = (new Registration())->hasFeedback((int) $event['id'], Auth::id());
        }
        $feedbackModel = new Feedback();
        $this->view('events/show', [
            'event' => $event,
            'registration' => $registration,
            'hasFeedback' => $hasFeedback,
            'feedbacks' => $feedbackModel->forEvent((int) $event['id']),
            'rating' => $feedbackModel->average((int) $event['id']),
        ]);
    }
}
