<!doctype html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= is_active('/register') ? '注册' : '登录' ?> · 校园票务</title>
    <link rel="icon" href="data:,">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
    <script defer src="<?= e(asset('js/app.js')) ?>"></script>
</head>
<body>
<main class="auth-shell">
    <aside class="auth-aside">
        <?php \App\Core\View::partial('partials/brand'); ?>
        <div>
            <?= icon('wave', 42) ?>
            <h1>下一场精彩，<br>在校园里见。</h1>
            <p>发现活动 · 在线报名 · 凭票入场</p>
        </div>
    </aside>
    <section class="auth-main">
        <div class="auth-card">
            <a class="more" href="<?= e(url('/')) ?>"><?= icon('prev', 15) ?> 返回首页</a>
            <?php \App\Core\View::partial('partials/flash'); ?>
            <?= $content ?>
        </div>
    </section>
</main>
</body>
</html>
