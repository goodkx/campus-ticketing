<?php
use App\Core\Auth;
use App\Core\View;

$user = Auth::user();
$links = ['/' => '首页', '/events' => '活动广场', '/announcements' => '通知公告'];
$subnav = [];
if ($user) {
    $roleHome = '/' . $user['role'];
    $centers = ['admin' => '管理后台', 'organizer' => '主办方中心', 'student' => '我的中心'];
    $links[$roleHome] = $centers[$user['role']];
    if (is_active($roleHome)) {
        $sections = [
            'student' => ['/tickets' => '我的电子票'],
            'organizer' => ['/events' => '活动管理', '/events/create' => '发布活动'],
            'admin' => ['/events' => '活动审核', '/users' => '用户管理', '/categories' => '分类管理', '/venues' => '场地管理', '/announcements' => '公告管理', '/audit' => '审计日志'],
        ];
        $subnav = ['' => '概览'] + $sections[$user['role']] + ['/profile' => '个人资料'];
        $activeSection = '';
        foreach ($subnav as $suffix => $label) {
            if (is_active($roleHome . $suffix)) {
                $activeSection = $suffix;
            }
        }
    }
}
?>
<!doctype html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? config('app.name')) ?></title>
    <link rel="icon" href="data:,">
    <?php if (is_active('/') && isset($slides[0]) && event_art($slides[0]) === 'live'): ?>
        <link rel="preload" as="image" href="<?= e(url('/assets/img/live.webp')) ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
    <script defer src="<?= e(asset('js/app.js')) ?>"></script>
</head>
<body>
<header class="site-header">
    <div class="container nav">
        <?php View::partial('partials/brand'); ?>
        <nav class="nav-links" aria-label="主导航">
            <?php foreach ($links as $path => $label): ?>
                <a <?= is_active($path) ? 'aria-current="page"' : '' ?> href="<?= e(url($path)) ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
        <form class="nav-search" role="search" action="<?= e(url('/events')) ?>">
            <button aria-label="搜索活动"><?= icon('search', 19) ?></button>
            <input aria-label="活动关键词" type="search" placeholder="搜索感兴趣的活动" name="keyword" value="<?= e($filters['keyword'] ?? '') ?>">
        </form>
        <div class="nav-user">
            <?php if ($user): ?>
                <a class="profile" href="<?= e(url($roleHome . '/profile')) ?>" aria-label="个人资料"><b><?= e(mb_substr($user['real_name'], 0, 1)) ?></b><span><?= e($user['real_name']) ?></span></a>
                <a href="<?= e(url('/logout')) ?>">退出</a>
            <?php else: ?>
                <a href="<?= e(url('/login')) ?>">登录</a>
                <a class="btn primary" href="<?= e(url('/register')) ?>">注册</a>
            <?php endif; ?>
        </div>
    </div>
    <?php if ($subnav): ?>
        <nav class="container subnav" aria-label="个人中心导航">
            <?php foreach ($subnav as $suffix => $label): ?>
                <a <?= $activeSection === $suffix ? 'aria-current="page"' : '' ?> href="<?= e(url($roleHome . $suffix)) ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
    <?php endif; ?>
</header>
<main class="page" tabindex="-1">
    <div class="container">
        <?php View::partial('partials/flash'); ?>
        <?= $content ?>
    </div>
</main>
<footer class="site-footer">
    <div class="container">
        <span>© <?= date('Y') ?> 校园票务 · 校园活动报名与电子票务系统</span>
        <a href="<?= e(url('/announcements')) ?>">通知公告 <?= icon('next', 14) ?></a>
    </div>
</footer>
</body>
</html>
