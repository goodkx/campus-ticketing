<?php
use App\Core\Auth;

$user = Auth::user();
?>
<div class="page-head">
    <div>
        <span class="badge info">学生中心</span>
        <h1 style="margin-top:10px;">你好，<?= e($user['real_name']) ?></h1>
        <p>这里是你的活动报名、电子票与推荐活动概览。</p>
    </div>
    <div class="btn-group">
        <a class="btn ghost" href="<?= e(url('/events')) ?>">浏览活动</a>
        <a class="btn primary" href="<?= e(url('/student/tickets')) ?>">我的电子票</a>
    </div>
</div>

<div class="grid grid-4">
    <div class="card stat-card">
        <div><div class="stat-label">累计报名</div><div class="stat-value"><?= (int) $stats['total'] ?></div></div>
        <div class="stat-icon"><?= icon('grid', 22) ?></div>
    </div>
    <div class="card stat-card">
        <div><div class="stat-label">待参加</div><div class="stat-value"><?= (int) $stats['active'] ?></div></div>
        <div class="stat-icon orange"><?= icon('date', 22) ?></div>
    </div>
    <div class="card stat-card">
        <div><div class="stat-label">已签到</div><div class="stat-value"><?= (int) $stats['checked_in'] ?></div></div>
        <div class="stat-icon green"><?= icon('check', 22) ?></div>
    </div>
    <div class="card stat-card">
        <div><div class="stat-label">电子票</div><div class="stat-value"><?= (int) $stats['total'] ?></div></div>
        <div class="stat-icon"><?= icon('ticket', 22) ?></div>
    </div>
</div>

<div class="split mt-3">
    <section class="card">
        <div class="card-head">
            <h3>最近报名</h3>
            <a class="btn ghost sm" href="<?= e(url('/student/tickets')) ?>">全部记录</a>
        </div>
        <?php if (!$registrations): ?>
            <div class="empty">
                <strong>还没有报名记录</strong>
                去活动广场挑一场感兴趣的活动吧。
                <div class="mt-2"><a class="btn primary sm" href="<?= e(url('/events')) ?>">去报名</a></div>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th>活动</th><th>时间</th><th>状态</th><th>操作</th></tr></thead>
                    <tbody>
                    <?php foreach ($registrations as $registration): ?>
                        <tr>
                            <td>
                                <div class="table-title"><?= e($registration['title']) ?></div>
                                <div class="table-sub"><?= e($registration['venue_name'] ?? '') ?></div>
                            </td>
                            <td><?= e(format_datetime($registration['start_time'], 'm-d H:i')) ?></td>
                            <td><span class="badge <?= pass_state($registration) === '待入场' ? 'info' : ($registration['status'] === 'checked_in' ? 'success' : 'muted') ?>"><?= e(pass_state($registration)) ?></span></td>
                            <td><a class="btn soft sm" href="<?= e(url('/student/tickets/' . (int) $registration['id'])) ?>">电子票</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <aside class="card card-pad">
        <div class="section-head" style="margin-bottom:14px;">
            <div><h2 style="font-size:17px;">通知公告</h2></div>
            <a class="btn ghost sm" href="<?= e(url('/announcements')) ?>">更多</a>
        </div>
        <?php if (!$announcements): ?>
            <p class="text-muted">暂无公告。</p>
        <?php else: ?>
            <div class="timeline">
                <?php foreach ($announcements as $announcement): ?>
                    <div class="timeline-item">
                        <strong><a href="<?= e(url('/announcements/' . (int) $announcement['id'])) ?>"><?= e($announcement['title']) ?></a></strong>
                        <span><?= e(format_date($announcement['created_at'])) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </aside>
</div>

<section class="section">
    <div class="section-head">
        <div><h2>为你推荐</h2><p>根据你报名过的活动分类推荐</p></div>
        <a class="btn ghost sm" href="<?= e(url('/events')) ?>">更多活动 →</a>
    </div>
    <?php if (!$recommended): ?>
        <div class="card empty"><strong>暂无推荐</strong>先去活动广场逛逛吧。</div>
    <?php else: ?>
        <div class="grid grid-3">
            <?php foreach ($recommended as $event): ?>
                <?php \App\Core\View::partial('partials/event_card', ['event' => $event]); ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
