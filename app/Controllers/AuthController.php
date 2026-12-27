<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Captcha;
use App\Core\Controller;
use App\Core\Flash;
use App\Core\Validator;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            $this->redirect($this->homeForRole(Auth::role()));
        }
        $remembered = $_COOKIE['remember_username'] ?? '';
        $this->view('auth/login', [
            'remembered' => $remembered,
            'next' => (string) $this->query('next', ''),
        ], 'layouts/auth');
    }

    public function login(): void
    {
        $login = trim((string) $this->post('login', ''));
        $password = (string) $this->post('password', '');
        $captcha = (string) $this->post('captcha', '');
        $next = (string) $this->post('next', '');
        Flash::setInput(['login' => $login]);

        if ($login === '' || $password === '') {
            flash('error', '请输入账号和密码。');
            $this->redirect('/login');
        }
        if (!Captcha::verify($captcha, (string) $this->post('captcha_id', ''))) {
            flash('error', '验证码错误或已过期。图片已更新，请输入新图中的 4 个字符。');
            $this->redirect('/login');
        }
        if (!Auth::attempt($login, $password)) {
            flash('error', '账号或密码错误，或账号已被停用。');
            $this->redirect('/login');
        }
        if ($this->post('remember') === '1') {
            setcookie('remember_username', $login, time() + 7 * 86400, '/', '', false, true);
        } else {
            setcookie('remember_username', '', time() - 3600, '/', '', false, true);
        }
        $this->audit('auth.login', 'user', Auth::id(), '用户登录');
        flash('success', '登录成功，欢迎回来。');
        $target = $this->safeNext($next);
        $this->redirect($target !== '' ? $target : $this->homeForRole(Auth::role()));
    }

    public function showRegister(): void
    {
        if (Auth::check()) {
            $this->redirect($this->homeForRole(Auth::role()));
        }
        $this->view('auth/register', [], 'layouts/auth');
    }

    public function register(): void
    {
        $data = [
            'username' => trim((string) $this->post('username', '')),
            'real_name' => trim((string) $this->post('real_name', '')),
            'student_no' => trim((string) $this->post('student_no', '')),
            'phone' => trim((string) $this->post('phone', '')),
            'email' => trim((string) $this->post('email', '')),
        ];
        $password = (string) $this->post('password', '');
        $confirm = (string) $this->post('password_confirm', '');
        $captcha = (string) $this->post('captcha', '');
        Flash::setInput($data);

        $validator = new Validator();
        $validator->required('username', $data['username'], '用户名')
            ->regex('username', $data['username'], '/^[A-Za-z0-9_]{3,20}$/', '用户名需为 3-20 位字母、数字或下划线。')
            ->required('real_name', $data['real_name'], '真实姓名')
            ->length('real_name', $data['real_name'], 2, 20, '真实姓名')
            ->required('student_no', $data['student_no'], '学号')
            ->regex('student_no', $data['student_no'], '/^\d{8,12}$/', '学号应为 8-12 位数字。')
            ->required('phone', $data['phone'], '手机号')
            ->regex('phone', $data['phone'], '/^1[3-9]\d{9}$/', '手机号格式不正确。')
            ->email('email', $data['email'])
            ->required('password', $password, '密码')
            ->length('password', $password, 6, 32, '密码');
        if ($password !== $confirm) {
            $validator->add('password_confirm', '两次输入的密码不一致。');
        }
        if (!Captcha::verify($captcha, (string) $this->post('captcha_id', ''))) {
            $validator->add('captcha', '验证码错误或已过期。');
        }

        $userModel = new User();
        if (!$validator->fails() && $userModel->findByLogin($data['username'])) {
            $validator->add('username', '该用户名已被注册。');
        }
        if (!$validator->fails() && $userModel->findByLogin($data['student_no'])) {
            $validator->add('student_no', '该学号已被注册。');
        }
        if ($validator->fails()) {
            flash('error', $validator->first());
            $this->redirect('/register');
        }

        $data['password'] = $password;
        $data['role'] = 'student';
        $id = $userModel->create($data);
        $user = $userModel->find($id);
        Auth::login($user);
        $this->audit('auth.register', 'user', $id, '学生注册');
        flash('success', '注册成功，已自动登录。');
        $this->redirect('/student');
    }

    public function logout(): void
    {
        $this->audit('auth.logout', 'user', Auth::id(), '用户退出');
        Auth::logout();
        flash('success', '你已安全退出。');
        $this->redirect('/');
    }

    private function homeForRole(string $role): string
    {
        if ($role === 'admin') {
            return '/admin';
        }
        if ($role === 'organizer') {
            return '/organizer';
        }
        return '/student';
    }

    private function safeNext(string $next): string
    {
        $next = trim($next);
        if ($next === '' || strpos($next, '//') === 0 || $next[0] !== '/') {
            return '';
        }
        if (preg_match('#^/[a-zA-Z0-9/_\-?=&%.]*$#', $next)) {
            return $next;
        }
        return '';
    }
}
