<?php
$max = 1;
foreach ($chart as $row) {
    $max = max($max, (int) $row['registered_count']);
}
?>
<div class="page-head">
    <div>
        <span class="badge info">主办方中心</span>
        <h1 style="margin-top:10px;">活动运营概览</h1>
        <p>管理你发布的活动、报名名单与现场签到。</p>
    </div>
    <a class="btn primary" href="<?= e(url('/organizer/events/create')) ?>">+ 发布新活动</a>
</div>

<div class="grid grid-4">
    <div class="card stat-card"><div><div class="stat-label">我的活动</div><div class="stat-value"><?= (int) $stats['events'] ?></div></div><div class="stat-icon"><?= icon('grid', 22) ?></div></div>
    <div class="card stat-card"><div><div class="stat-label">已发布</div><div class="stat-value"><?= (int) $stats['published'] ?></div></div><div class="stat-icon green"><?= icon('check', 22) ?></div></div>
    <div class="card stat-card"><div><div class="stat-label">报名人次</div><div class="stat-value"><?= (int) $stats['registrations'] ?></div></div><div class="stat-icon orange"><?= icon('people', 22) ?></div></div>
    <div class="card stat-card"><div><div class="stat-label">已签到</div><div class="stat-value"><?= (int) $stats['checked_in'] ?></div></div><div class="stat-icon red"><?= icon('ticket', 22) ?></div></div>
</div>

<div class="split mt-3">
    <section class="card">
        <div class="card-head"><h3>最近活动</h3><a class="btn ghost sm" href="<?= e(url('/organizer/events')) ?>">全部活动</a></div>
        <?php if (!$events): ?>
            <div class="empty"><strong>还没有活动</strong>创建第一场校园活动吧。<div class="mt-2"><a class="btn primary sm" href="<?= e(url('/organizer/events/create')) ?>">创建活动</a></div></div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th>活动</th><th>时间</th><th>状态</th><th>报名</th><th>操作</th></tr></thead>
                    <tbody>
                    <?php foreach ($events as $event): ?>
                        <tr>
                            <td><div class="table-title"><?= e($event['title']) ?></div><div class="table-sub"><?= e($event['category_name'] ?? '') ?> · <?= e($event['venue_name'] ?? '') ?></div></td>
                            <td><?= e(format_datetime($event['start_time'], 'm-d H:i')) ?></td>
                            <td><span class="badge <?= status_class($event['status']) ?>"><?= e(status_text($event['status'], 'event')) ?></span></td>
                            <td><?= (int) $event['registered_count'] ?> / <?= (int) $event['capacity'] ?></td>
                            <td><a class="btn soft sm" href="<?= e(url('/organizer/events/' . (int) $event['id'] . '/edit')) ?>">管理</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <aside class="card card-pad">
        <h3 style="margin:0 0 18px;font-size:16px;">活动报名对比</h3>
        <?php if (!$chart): ?>
            <p class="text-muted">暂无数据。</p>
        <?php else: ?>
            <div class="chart-bars">
                <?php foreach ($chart as $row): ?>
                    <div class="chart-row">
                        <span class="label" title="<?= e($row['title']) ?>"><?= e(str_limit($row['title'], 8)) ?></span>
                        <span class="track"><span style="width:<?= (int) round((int) $row['registered_count'] / $max * 100) ?>%"></span></span>
                        <span class="value"><?= (int) $row['registered_count'] ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
            <p class="text-muted mt-2" style="font-size:12px;">柱状长度为报名人数相对值，悬停可查看活动名称。</p>
        <?php endif; ?>
    </aside>
</div>
