<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\CsvExporter;
use App\Core\Database;
use App\Core\ExporterInterface;
use App\Core\HtmlExporter;
use App\Core\Pagination;
use App\Core\Upload;
use App\Core\Validator;
use App\Models\Category;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use App\Models\Venue;

class OrganizerController extends Controller
{
    public function dashboard(): void
    {
        $this->requireRole(['organizer']);
        $db = Database::instance();
        $stats = [
            'events' => (int) $db->fetchValue('SELECT COUNT(*) FROM events WHERE organizer_id = ?', [Auth::id()]),
            'published' => (int) $db->fetchValue(
                'SELECT COUNT(*) FROM events WHERE organizer_id = ? AND status = "published"',
                [Auth::id()]
            ),
            'registrations' => (int) $db->fetchValue(
                'SELECT COUNT(*) FROM registrations r JOIN events e ON e.id = r.event_id
                 WHERE e.organizer_id = ? AND r.status IN ("registered", "checked_in")',
                [Auth::id()]
            ),
            'checked_in' => (int) $db->fetchValue(
                'SELECT COUNT(*) FROM registrations r JOIN events e ON e.id = r.event_id
                 WHERE e.organizer_id = ? AND r.status = "checked_in"',
                [Auth::id()]
            ),
        ];
        $events = $db->fetchAll(
            'SELECT e.*, c.name AS category_name, v.name AS venue_name,
                    COALESCE(s.registered_count, 0) AS registered_count
             FROM events e
             LEFT JOIN categories c ON c.id = e.category_id
             LEFT JOIN venues v ON v.id = e.venue_id
             LEFT JOIN v_event_stats s ON s.id = e.id
             WHERE e.organizer_id = ? ORDER BY e.created_at DESC LIMIT 5',
            [Auth::id()]
        );
        $chart = $db->fetchAll(
            'SELECT e.title, COALESCE(s.registered_count, 0) AS registered_count, COALESCE(s.checked_in_count, 0) AS checked_in_count
             FROM events e LEFT JOIN v_event_stats s ON s.id = e.id
             WHERE e.organizer_id = ? ORDER BY e.created_at DESC LIMIT 6',
            [Auth::id()]
        );
        $this->view('organizer/dashboard', [
            'stats' => $stats,
            'events' => $events,
            'chart' => array_reverse($chart),
        ]);
    }

    public function events(): void
    {
        $this->requireRole(['organizer']);
        $page = max(1, (int) $this->query('page', 1));
        $perPage = 8;
        $keyword = trim((string) $this->query('keyword', ''));
        $status = trim((string) $this->query('status', ''));
        [$rows, $total] = (new Event())->forOrganizer(Auth::id(), $keyword, $status, $perPage, ($page - 1) * $perPage);
        $this->view('organizer/events', [
            'events' => $rows,
            'pagination' => Pagination::make($total, $perPage, $page),
            'keyword' => $keyword,
            'status' => $status,
        ]);
    }

    public function create(): void
    {
        $this->requireRole(['organizer']);
        $this->view('organizer/event_form', [
            'event' => null,
            'categories' => (new Category())->all(true),
            'venues' => (new Venue())->all(true),
        ]);
    }

    public function store(): void
    {
        $this->requireRole(['organizer']);
        $data = $this->validateEvent();
        $data['organizer_id'] = Auth::id();
        $data['status'] = 'draft';
        [$data['poster'], $data['poster_thumb']] = $this->uploadPoster();
        $id = (new Event())->create($data);
        $this->audit('event.create', 'event', $id, '创建活动：' . $data['title']);
        flash('success', '活动草稿已保存，提交审核后即可发布。');
        $this->redirect('/organizer/events/' . $id . '/edit');
    }

    public function edit(string $id): void
    {
        $this->requireRole(['organizer']);
        $event = $this->ownedEvent((int) $id);
        $this->view('organizer/event_form', [
            'event' => $event,
            'categories' => (new Category())->all(true),
            'venues' => (new Venue())->all(true),
        ]);
    }

    public function update(string $id): void
    {
        $this->requireRole(['organizer']);
        $event = $this->ownedEvent((int) $id);
        $data = $this->validateEvent();
        [$data['poster'], $data['poster_thumb']] = $this->uploadPoster($event);
        (new Event())->update((int) $id, $data);
        $this->audit('event.update', 'event', (int) $id, '更新活动：' . $data['title']);
        flash('success', '活动信息已更新。');
        $this->redirect('/organizer/events/' . (int) $id . '/edit');
    }

    public function delete(string $id): void
    {
        $this->requireRole(['organizer']);
        $event = $this->ownedEvent((int) $id);
        try {
            (new Event())->delete((int) $id);
            if (!empty($event['poster'])) {
                Upload::delete((string) $event['poster']);
            }
            if (!empty($event['poster_thumb'])) {
                Upload::delete((string) $event['poster_thumb']);
            }
            $this->audit('event.delete', 'event', (int) $id, '删除活动：' . $event['title']);
            flash('success', '活动已删除。');
        } catch (\Throwable $e) {
            flash('error', $e->getMessage());
        }
        $this->redirect('/organizer/events');
    }

    public function submit(string $id): void
    {
        $this->requireRole(['organizer']);
        $event = $this->ownedEvent((int) $id);
        if (!in_array($event['status'], ['draft', 'rejected'], true)) {
            flash('warning', '当前状态不能提交审核。');
            $this->redirect('/organizer/events');
        }
        (new Event())->updateStatus((int) $id, 'pending');
        $this->audit('event.submit', 'event', (int) $id, '提交活动审核：' . $event['title']);
        flash('success', '已提交管理员审核。');
        $this->redirect('/organizer/events');
    }

    public function registrations(string $id): void
    {
        $this->requireRole(['organizer']);
        $event = $this->ownedEvent((int) $id);
        $page = max(1, (int) $this->query('page', 1));
        $perPage = 12;
        $keyword = trim((string) $this->query('keyword', ''));
        $status = trim((string) $this->query('status', ''));
        [$rows, $total] = (new Registration())->forEvent((int) $id, $keyword, $status, $perPage, ($page - 1) * $perPage);
        $this->view('organizer/registrations', [
            'event' => $event,
            'registrations' => $rows,
            'pagination' => Pagination::make($total, $perPage, $page),
            'keyword' => $keyword,
            'status' => $status,
        ]);
    }

    public function export(string $id): void
    {
        $this->requireRole(['organizer']);
        $event = $this->ownedEvent((int) $id);
        $rows = (new Registration())->exportRows((int) $id);
        $headers = ['票号', '姓名', '账号', '学号', '手机号', '状态', '报名时间', '签到时间'];
        $exporter = $this->exporter((string) $this->query('format', 'csv'));
        $this->audit('event.export', 'event', (int) $id, '导出报名名单：' . $event['title']);
        $exporter->export('event-' . $id . '-registrations', $headers, $rows);
    }

    public function checkinPage(string $id): void
    {
        $this->requireRole(['organizer']);
        $event = $this->ownedEvent((int) $id);
        $db = Database::instance();
        $stats = [
            'registered' => (int) $db->fetchValue(
                'SELECT COUNT(*) FROM registrations WHERE event_id = ? AND status = "registered"',
                [(int) $id]
            ),
            'checked_in' => (int) $db->fetchValue(
                'SELECT COUNT(*) FROM registrations WHERE event_id = ? AND status = "checked_in"',
                [(int) $id]
            ),
        ];
        $this->view('organizer/checkin', [
            'recent' => $db->fetchAll(
                'SELECT r.checked_in_at, RIGHT(r.ticket_code, 4) AS suffix, u.real_name
                 FROM registrations r JOIN users u ON u.id = r.user_id
                 WHERE r.event_id = ? AND r.status = "checked_in"
                 ORDER BY r.checked_in_at DESC, r.id DESC LIMIT 5',
                [(int) $id]
            ),
            'event' => $event,
            'stats' => $stats,
        ]);
    }

    public function checkin(string $id): void
    {
        $this->requireRole(['organizer']);
        $event = $this->ownedEvent((int) $id);
        $code = strtoupper(trim((string) $this->post('ticket_code', '')));
        if ($code === '') {
            flash('error', '请输入电子票号。');
            $this->redirect('/organizer/events/' . (int) $id . '/checkin');
        }
        try {
            $registration = (new Registration())->checkIn($code, (int) $id, Auth::id());
            $this->audit('registration.checkin', 'registration', (int) $registration['id'], '签到票号：' . $code);
            flash('success', '签到成功：' . $registration['user_name'] . '（' . $code . '）');
        } catch (\Throwable $e) {
            flash('error', $e->getMessage());
        }
        $this->redirect('/organizer/events/' . (int) $id . '/checkin');
    }

    public function profile(): void
    {
        $this->requireRole(['organizer']);
        $this->view('organizer/profile', [
            'user' => (new User())->find(Auth::id()),
        ]);
    }

    public function updateProfile(): void
    {
        $this->requireRole(['organizer']);
        $data = [
            'real_name' => trim((string) $this->post('real_name', '')),
            'student_no' => null,
            'phone' => trim((string) $this->post('phone', '')),
            'email' => trim((string) $this->post('email', '')),
        ];
        $validator = new Validator();
        $validator->required('real_name', $data['real_name'], '真实姓名')
            ->length('real_name', $data['real_name'], 2, 20, '真实姓名')
            ->regex('phone', $data['phone'], '/^1[3-9]\d{9}$/', '手机号格式不正确。')
            ->email('email', $data['email']);
        if ($validator->fails()) {
            flash('error', $validator->first());
            $this->redirect('/organizer/profile');
        }
        (new User())->updateProfile(Auth::id(), $data);
        $_SESSION['user']['real_name'] = $data['real_name'];
        $this->audit('profile.update', 'user', Auth::id(), '更新个人资料');
        flash('success', '个人资料已更新。');
        $this->redirect('/organizer/profile');
    }

    public function updateAvatar(): void
    {
        $this->requireRole(['organizer']);
        try {
            $image = Upload::image($_FILES['avatar'] ?? [], 'avatars');
            (new User())->updateAvatar(Auth::id(), $image['path']);
            $this->audit('profile.avatar', 'user', Auth::id(), '更新头像');
            flash('success', '头像已更新。');
        } catch (\Throwable $e) {
            flash('error', $e->getMessage());
        }
        $this->redirect('/organizer/profile');
    }

    private function validateEvent(): array
    {
        $data = [
            'title' => trim((string) $this->post('title', '')),
            'category_id' => (int) $this->post('category_id', 0),
            'venue_id' => (int) $this->post('venue_id', 0),
            'description' => trim((string) $this->post('description', '')),
            'start_time' => trim((string) $this->post('start_time', '')),
            'end_time' => trim((string) $this->post('end_time', '')),
            'registration_deadline' => trim((string) $this->post('registration_deadline', '')),
            'capacity' => (int) $this->post('capacity', 0),
        ];
        $validator = new Validator();
        $validator->required('title', $data['title'], '活动标题')
            ->length('title', $data['title'], 2, 100, '活动标题')
            ->required('category_id', $data['category_id'], '活动分类')
            ->required('venue_id', $data['venue_id'], '活动场地')
            ->required('description', $data['description'], '活动介绍')
            ->length('description', $data['description'], 10, 5000, '活动介绍')
            ->dateTime('start_time', $data['start_time'], '开始时间')
            ->dateTime('end_time', $data['end_time'], '结束时间')
            ->dateTime('registration_deadline', $data['registration_deadline'], '报名截止时间')
            ->integer('capacity', $data['capacity'], '活动容量')
            ->min('capacity', $data['capacity'], 1, '活动容量')
            ->max('capacity', $data['capacity'], 5000, '活动容量');
        if ($validator->fails()) {
            flash('error', $validator->first());
            \App\Core\Flash::setInput($data);
            back('/organizer/events');
        }
        if (strtotime($data['start_time']) >= strtotime($data['end_time'])) {
            flash('error', '结束时间必须晚于开始时间。');
            \App\Core\Flash::setInput($data);
            back('/organizer/events');
        }
        if (strtotime($data['registration_deadline']) > strtotime($data['start_time'])) {
            flash('error', '报名截止时间不能晚于活动开始时间。');
            \App\Core\Flash::setInput($data);
            back('/organizer/events');
        }
        $data['start_time'] = date('Y-m-d H:i:s', strtotime($data['start_time']));
        $data['end_time'] = date('Y-m-d H:i:s', strtotime($data['end_time']));
        $data['registration_deadline'] = date('Y-m-d H:i:s', strtotime($data['registration_deadline']));
        return $data;
    }

    private function uploadPoster(?array $existing = null): array
    {
        if (!isset($_FILES['poster']) || (int) $_FILES['poster']['error'] === UPLOAD_ERR_NO_FILE) {
            return [$existing['poster'] ?? '', $existing['poster_thumb'] ?? ''];
        }
        try {
            $image = Upload::image($_FILES['poster'], 'events');
            return [$image['path'], $image['thumb']];
        } catch (\Throwable $e) {
            flash('error', $e->getMessage());
            back('/organizer/events');
        }
        return ['', ''];
    }

    private function ownedEvent(int $id): array
    {
        $event = (new Event())->find($id);
        if (!$event || (int) $event['organizer_id'] !== Auth::id()) {
            $this->notFound('活动不存在，或你不具备管理权限。');
        }
        return $event;
    }

    private function exporter(string $format): ExporterInterface
    {
        return strtolower($format) === 'html' ? new HtmlExporter() : new CsvExporter();
    }
}
