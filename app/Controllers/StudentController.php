<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Barcode;
use App\Core\Controller;
use App\Core\Upload;
use App\Core\Validator;
use App\Core\View;
use App\Models\Announcement;
use App\Models\Event;
use App\Models\Feedback;
use App\Models\Registration;
use App\Models\User;

class StudentController extends Controller
{
    public function dashboard(): void
    {
        $this->requireRole(['student']);
        $registrationModel = new Registration();
        $eventModel = new Event();
        $this->view('student/dashboard', [
            'stats' => $registrationModel->statsForUser(Auth::id()),
            'registrations' => array_slice($registrationModel->forUser(Auth::id()), 0, 5),
            'recommended' => $eventModel->recommended(Auth::id(), 3),
            'announcements' => (new Announcement())->published(3),
        ]);
    }

    public function register(string $id): void
    {
        $this->requireRole(['student']);
        $eventModel = new Event();
        $event = $eventModel->find((int) $id);
        if (!$event) {
            $this->notFound('活动不存在。');
        }
        try {
            $registrationId = (new Registration())->register((int) $id, Auth::id());
            $this->audit('registration.create', 'event', (int) $id, '报名活动：' . $event['title']);
            flash('success', '报名成功，电子票已生成。');
            $this->redirect('/student/tickets/' . $registrationId);
        } catch (\Throwable $e) {
            flash('error', $e->getMessage());
            $this->redirect('/events/' . (int) $id);
        }
    }

    public function cancel(string $id): void
    {
        $this->requireRole(['student']);
        try {
            (new Registration())->cancel((int) $id, Auth::id());
            $this->audit('registration.cancel', 'registration', (int) $id, '取消报名');
            flash('success', '已取消报名，名额已释放。');
        } catch (\Throwable $e) {
            flash('error', $e->getMessage());
        }
        $this->redirect('/student/tickets');
    }

    public function tickets(): void
    {
        $this->requireRole(['student']);
        $this->view('student/tickets', [
            'registrations' => (new Registration())->forUser(Auth::id()),
        ]);
    }

    public function ticket(string $id): void
    {
        $this->requireRole(['student']);
        $registration = (new Registration())->findForUser((int) $id, Auth::id());
        if (!$registration) {
            $this->notFound('电子票不存在。');
        }
        $this->view('student/ticket', ['registration' => $registration]);
    }

    public function ticketStatus(string $id): void
    {
        $this->requireRole(['student']);
        $registration = (new Registration())->findForUser((int) $id, Auth::id());
        header('Cache-Control: no-store');
        if (!$registration) {
            $this->json(['error' => '电子票不存在'], 404);
        }
        $this->json(['state' => pass_state($registration), 'code' => $registration['ticket_code']]);
    }

    public function downloadTicket(string $id): void
    {
        $this->requireRole(['student']);
        $registration = (new Registration())->findForUser((int) $id, Auth::id());
        if (!$registration) {
            $this->notFound('电子票不存在。');
        }
        $html = View::renderToString('student/ticket_print', ['registration' => $registration], '');
        $filename = 'ticket-' . $registration['ticket_code'] . '.html';
        header('Content-Type: text/html; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        echo $html;
        exit;
    }

    public function barcode(string $id): void
    {
        $this->requireRole(['student']);
        $registration = (new Registration())->findForUser((int) $id, Auth::id());
        if (!$registration) {
            abort(404, '电子票不存在。');
        }
        if (pass_state($registration) !== '待入场') {
            abort(409, '当前电子票不可用于入场。');
        }
        Barcode::png((string) $registration['ticket_code']);
        exit;
    }

    public function feedback(string $id): void
    {
        $this->requireRole(['student']);
        $eventModel = new Event();
        $event = $eventModel->find((int) $id);
        if (!$event) {
            $this->notFound('活动不存在。');
        }
        $registration = (new Registration())->findByEventAndUser((int) $id, Auth::id());
        if (!$registration || !in_array($registration['status'], ['checked_in', 'registered'], true)) {
            flash('error', '只有报名过的学生才能评价活动。');
            $this->redirect('/events/' . (int) $id);
        }
        if ((new Registration())->hasFeedback((int) $id, Auth::id())) {
            flash('warning', '你已经评价过该活动。');
            $this->redirect('/events/' . (int) $id);
        }
        $rating = (int) $this->post('rating', 0);
        $content = trim((string) $this->post('content', ''));
        $validator = new Validator();
        $validator->in('rating', $rating, [1, 2, 3, 4, 5], '评分')
            ->required('content', $content, '评价内容')
            ->length('content', $content, 2, 300, '评价内容');
        if ($validator->fails()) {
            flash('error', $validator->first());
            $this->redirect('/events/' . (int) $id);
        }
        (new Feedback())->create((int) $id, Auth::id(), $rating, $content);
        $this->audit('feedback.create', 'event', (int) $id, '评价活动：' . $event['title']);
        flash('success', '评价已提交，感谢你的反馈。');
        $this->redirect('/events/' . (int) $id);
    }

    public function profile(): void
    {
        $this->requireRole(['student']);
        $this->view('student/profile', [
            'user' => (new User())->find(Auth::id()),
        ]);
    }

    public function updateProfile(): void
    {
        $this->requireRole(['student']);
        $data = [
            'real_name' => trim((string) $this->post('real_name', '')),
            'student_no' => trim((string) $this->post('student_no', '')),
            'phone' => trim((string) $this->post('phone', '')),
            'email' => trim((string) $this->post('email', '')),
        ];
        $validator = new Validator();
        $validator->required('real_name', $data['real_name'], '真实姓名')
            ->length('real_name', $data['real_name'], 2, 20, '真实姓名')
            ->regex('student_no', $data['student_no'], '/^\d{8,12}$/', '学号应为 8-12 位数字。')
            ->regex('phone', $data['phone'], '/^1[3-9]\d{9}$/', '手机号格式不正确。')
            ->email('email', $data['email']);
        if ($validator->fails()) {
            flash('error', $validator->first());
            $this->redirect('/student/profile');
        }
        (new User())->updateProfile(Auth::id(), $data);
        $_SESSION['user']['real_name'] = $data['real_name'];
        $this->audit('profile.update', 'user', Auth::id(), '更新个人资料');
        flash('success', '个人资料已更新。');
        $this->redirect('/student/profile');
    }

    public function updateAvatar(): void
    {
        $this->requireRole(['student']);
        try {
            $image = Upload::image($_FILES['avatar'] ?? [], 'avatars');
            (new User())->updateAvatar(Auth::id(), $image['path']);
            $this->audit('profile.avatar', 'user', Auth::id(), '更新头像');
            flash('success', '头像已更新。');
        } catch (\Throwable $e) {
            flash('error', $e->getMessage());
        }
        $this->redirect('/student/profile');
    }
}
