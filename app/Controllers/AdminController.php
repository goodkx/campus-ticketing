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
use App\Models\Announcement;
use App\Models\Category;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use App\Models\Venue;

class AdminController extends Controller
{
    public function dashboard(): void
    {
        $this->requireRole(['admin']);
        $db = Database::instance();
        $eventModel = new Event();
        $counts = $eventModel->counts();
        $counts['users'] = (int) $db->fetchValue('SELECT COUNT(*) FROM users');
        $counts['registrations'] = (int) $db->fetchValue('SELECT COUNT(*) FROM registrations WHERE status IN ("registered", "checked_in")');
        $counts['checked_in'] = (int) $db->fetchValue('SELECT COUNT(*) FROM registrations WHERE status = "checked_in"');
        $pending = $db->fetchAll(
            'SELECT e.*, u.real_name AS organizer_name, c.name AS category_name
             FROM events e LEFT JOIN users u ON u.id = e.organizer_id LEFT JOIN categories c ON c.id = e.category_id
             WHERE e.status = "pending" ORDER BY e.created_at ASC LIMIT 6'
        );
        $this->view('admin/dashboard', [
            'counts' => $counts,
            'pending' => $pending,
            'by_category' => $eventModel->byCategory(),
            'monthly' => $eventModel->monthlyRegistrations(6),
            'recent_logs' => $db->fetchAll(
                'SELECT a.*, u.real_name FROM audit_logs a LEFT JOIN users u ON u.id = a.user_id
                 ORDER BY a.id DESC LIMIT 8'
            ),
        ]);
    }

    public function events(): void
    {
        $this->requireRole(['admin']);
        $page = max(1, (int) $this->query('page', 1));
        $perPage = 10;
        $keyword = trim((string) $this->query('keyword', ''));
        $status = trim((string) $this->query('status', ''));
        [$rows, $total] = (new Event())->adminList($keyword, $status, $perPage, ($page - 1) * $perPage);
        $this->view('admin/events', [
            'events' => $rows,
            'pagination' => Pagination::make($total, $perPage, $page),
            'keyword' => $keyword,
            'status' => $status,
        ]);
    }

    public function approve(string $id): void
    {
        $this->requireRole(['admin']);
        $event = (new Event())->find((int) $id);
        if (!$event) {
            $this->notFound('活动不存在。');
        }
        if ($event['status'] !== 'pending') {
            flash('warning', '只有待审核活动可以审核通过。');
            $this->redirect('/admin/events');
        }
        (new Event())->updateStatus((int) $id, 'published', Auth::id());
        $this->audit('event.approve', 'event', (int) $id, '审核通过：' . $event['title']);
        flash('success', '活动已审核通过并发布。');
        $this->redirect('/admin/events');
    }

    public function reject(string $id): void
    {
        $this->requireRole(['admin']);
        $event = (new Event())->find((int) $id);
        if (!$event) {
            $this->notFound('活动不存在。');
        }
        $reason = trim((string) $this->post('reason', ''));
        if ($reason === '') {
            flash('error', '请填写驳回原因。');
            $this->redirect('/admin/events');
        }
        (new Event())->updateStatus((int) $id, 'rejected', Auth::id(), $reason);
        $this->audit('event.reject', 'event', (int) $id, '驳回活动：' . $event['title'] . '；原因：' . $reason);
        flash('success', '活动已驳回。');
        $this->redirect('/admin/events');
    }

    public function users(): void
    {
        $this->requireRole(['admin']);
        $page = max(1, (int) $this->query('page', 1));
        $perPage = 12;
        $keyword = trim((string) $this->query('keyword', ''));
        $role = trim((string) $this->query('role', ''));
        [$rows, $total] = (new User())->paginate($keyword, $role, $perPage, ($page - 1) * $perPage);
        $this->view('admin/users', [
            'users' => $rows,
            'pagination' => Pagination::make($total, $perPage, $page),
            'keyword' => $keyword,
            'role' => $role,
        ]);
    }

    public function updateRole(string $id): void
    {
        $this->requireRole(['admin']);
        $role = (string) $this->post('role', '');
        if (!in_array($role, ['student', 'organizer', 'admin'], true)) {
            flash('error', '角色不合法。');
            $this->redirect('/admin/users');
        }
        if ((int) $id === Auth::id() && $role !== 'admin') {
            flash('error', '不能修改自己的管理员角色。');
            $this->redirect('/admin/users');
        }
        (new User())->setRole((int) $id, $role);
        $this->audit('user.role', 'user', (int) $id, '修改角色为：' . role_name($role));
        flash('success', '用户角色已更新。');
        $this->redirect('/admin/users');
    }

    public function toggleStatus(string $id): void
    {
        $this->requireRole(['admin']);
        if ((int) $id === Auth::id()) {
            flash('error', '不能停用自己的账号。');
            $this->redirect('/admin/users');
        }
        (new User())->toggleStatus((int) $id);
        $this->audit('user.status', 'user', (int) $id, '切换用户启用状态');
        flash('success', '用户状态已切换。');
        $this->redirect('/admin/users');
    }

    public function categories(): void
    {
        $this->requireRole(['admin']);
        $this->view('admin/categories', ['categories' => (new Category())->all()]);
    }

    public function storeCategory(): void
    {
        $this->requireRole(['admin']);
        $name = trim((string) $this->post('name', ''));
        $color = trim((string) $this->post('color', '#2563eb'));
        $sort = (int) $this->post('sort_order', 0);
        $validator = new Validator();
        $validator->required('name', $name, '分类名称')->length('name', $name, 2, 30, '分类名称');
        if ($validator->fails()) {
            flash('error', $validator->first());
            $this->redirect('/admin/categories');
        }
        (new Category())->create($name, $color, $sort);
        $this->audit('category.create', 'category', null, '新增分类：' . $name);
        flash('success', '分类已添加。');
        $this->redirect('/admin/categories');
    }

    public function updateCategory(string $id): void
    {
        $this->requireRole(['admin']);
        $name = trim((string) $this->post('name', ''));
        $color = trim((string) $this->post('color', '#2563eb'));
        $sort = (int) $this->post('sort_order', 0);
        $status = (int) $this->post('status', 1);
        if ($name === '') {
            flash('error', '分类名称不能为空。');
            $this->redirect('/admin/categories');
        }
        (new Category())->update((int) $id, $name, $color, $sort, $status);
        $this->audit('category.update', 'category', (int) $id, '更新分类：' . $name);
        flash('success', '分类已更新。');
        $this->redirect('/admin/categories');
    }

    public function deleteCategory(string $id): void
    {
        $this->requireRole(['admin']);
        try {
            (new Category())->delete((int) $id);
            $this->audit('category.delete', 'category', (int) $id, '删除分类');
            flash('success', '分类已删除。');
        } catch (\Throwable $e) {
            flash('error', $e->getMessage());
        }
        $this->redirect('/admin/categories');
    }

    public function venues(): void
    {
        $this->requireRole(['admin']);
        $this->view('admin/venues', ['venues' => (new Venue())->all()]);
    }

    public function storeVenue(): void
    {
        $this->requireRole(['admin']);
        $name = trim((string) $this->post('name', ''));
        $address = trim((string) $this->post('address', ''));
        $capacity = (int) $this->post('capacity', 0);
        $validator = new Validator();
        $validator->required('name', $name, '场地名称')->required('address', $address, '场地地址')
            ->integer('capacity', $capacity, '场地容量')->min('capacity', $capacity, 1, '场地容量');
        if ($validator->fails()) {
            flash('error', $validator->first());
            $this->redirect('/admin/venues');
        }
        (new Venue())->create($name, $address, $capacity);
        $this->audit('venue.create', 'venue', null, '新增场地：' . $name);
        flash('success', '场地已添加。');
        $this->redirect('/admin/venues');
    }

    public function updateVenue(string $id): void
    {
        $this->requireRole(['admin']);
        $name = trim((string) $this->post('name', ''));
        $address = trim((string) $this->post('address', ''));
        $capacity = (int) $this->post('capacity', 0);
        $status = (int) $this->post('status', 1);
        if ($name === '' || $address === '' || $capacity < 1) {
            flash('error', '场地信息填写不完整。');
            $this->redirect('/admin/venues');
        }
        (new Venue())->update((int) $id, $name, $address, $capacity, $status);
        $this->audit('venue.update', 'venue', (int) $id, '更新场地：' . $name);
        flash('success', '场地已更新。');
        $this->redirect('/admin/venues');
    }

    public function deleteVenue(string $id): void
    {
        $this->requireRole(['admin']);
        try {
            (new Venue())->delete((int) $id);
            $this->audit('venue.delete', 'venue', (int) $id, '删除场地');
            flash('success', '场地已删除。');
        } catch (\Throwable $e) {
            flash('error', $e->getMessage());
        }
        $this->redirect('/admin/venues');
    }

    public function announcements(): void
    {
        $this->requireRole(['admin']);
        $page = max(1, (int) $this->query('page', 1));
        $perPage = 8;
        [$rows, $total] = (new Announcement())->all($perPage, ($page - 1) * $perPage);
        $this->view('admin/announcements', [
            'announcements' => $rows,
            'pagination' => Pagination::make($total, $perPage, $page),
        ]);
    }

    public function storeAnnouncement(): void
    {
        $this->requireRole(['admin']);
        $title = trim((string) $this->post('title', ''));
        $content = trim((string) $this->post('content', ''));
        $validator = new Validator();
        $validator->required('title', $title, '公告标题')->length('title', $title, 2, 100, '公告标题')
            ->required('content', $content, '公告内容')->length('content', $content, 5, 3000, '公告内容');
        if ($validator->fails()) {
            flash('error', $validator->first());
            $this->redirect('/admin/announcements');
        }
        $id = (new Announcement())->create($title, $content, Auth::id());
        $this->audit('announcement.create', 'announcement', $id, '发布公告：' . $title);
        flash('success', '公告已发布。');
        $this->redirect('/admin/announcements');
    }

    public function deleteAnnouncement(string $id): void
    {
        $this->requireRole(['admin']);
        (new Announcement())->delete((int) $id);
        $this->audit('announcement.delete', 'announcement', (int) $id, '删除公告');
        flash('success', '公告已删除。');
        $this->redirect('/admin/announcements');
    }

    public function auditLogs(): void
    {
        $this->requireRole(['admin']);
        $page = max(1, (int) $this->query('page', 1));
        $perPage = 20;
        $db = Database::instance();
        $total = (int) $db->fetchValue('SELECT COUNT(*) FROM audit_logs');
        $rows = $db->fetchAll(
            'SELECT a.*, u.real_name, u.username FROM audit_logs a LEFT JOIN users u ON u.id = a.user_id
             ORDER BY a.id DESC LIMIT ? OFFSET ?',
            [$perPage, ($page - 1) * $perPage]
        );
        $this->view('admin/audit', [
            'logs' => $rows,
            'pagination' => Pagination::make($total, $perPage, $page),
        ]);
    }

    public function exportAll(): void
    {
        $this->requireRole(['admin']);
        $db = Database::instance();
        $rows = $db->fetchAll(
            'SELECT e.title AS event_title, r.ticket_code, u.real_name, u.student_no,
                    CASE r.status WHEN "registered" THEN "已报名" WHEN "checked_in" THEN "已签到" ELSE "已取消" END AS status_text,
                    r.registered_at, r.checked_in_at
             FROM registrations r JOIN events e ON e.id = r.event_id JOIN users u ON u.id = r.user_id
             ORDER BY r.registered_at DESC'
        );
        $headers = ['活动', '票号', '姓名', '学号', '状态', '报名时间', '签到时间'];
        $exporter = $this->exporter((string) $this->query('format', 'csv'));
        $this->audit('admin.export', 'registration', null, '导出全部报名数据');
        $exporter->export('all-registrations-' . date('Ymd-His'), $headers, $rows);
    }

    public function profile(): void
    {
        $this->requireRole(['admin']);
        $this->view('admin/profile', [
            'user' => (new User())->find(Auth::id()),
        ]);
    }

    public function updateProfile(): void
    {
        $this->requireRole(['admin']);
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
            $this->redirect('/admin/profile');
        }
        (new User())->updateProfile(Auth::id(), $data);
        $_SESSION['user']['real_name'] = $data['real_name'];
        $this->audit('profile.update', 'user', Auth::id(), '更新个人资料');
        flash('success', '个人资料已更新。');
        $this->redirect('/admin/profile');
    }

    public function updateAvatar(): void
    {
        $this->requireRole(['admin']);
        try {
            $image = Upload::image($_FILES['avatar'] ?? [], 'avatars');
            (new User())->updateAvatar(Auth::id(), $image['path']);
            $this->audit('profile.avatar', 'user', Auth::id(), '更新头像');
            flash('success', '头像已更新。');
        } catch (\Throwable $e) {
            flash('error', $e->getMessage());
        }
        $this->redirect('/admin/profile');
    }

    private function exporter(string $format): ExporterInterface
    {
        return strtolower($format) === 'html' ? new HtmlExporter() : new CsvExporter();
    }
}
