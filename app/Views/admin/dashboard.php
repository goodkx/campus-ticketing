<?php
$maxCategory = 1;
foreach ($by_category as $row) {
    $maxCategory = max($maxCategory, (int) $row['total']);
}
$maxMonth = 1;
foreach ($monthly as $row) {
    $maxMonth = max($maxMonth, (int) $row['total']);
}
?>
<div class="page-head">
    <div>
        <span class="badge danger">系统后台</span>
        <h1 style="margin-top:10px;">运营驾驶舱</h1>
        <p>活动审核、用户管理、数据统计与系统审计。</p>
    </div>
    <div class="btn-group">
        <a class="btn ghost" href="<?= e(url('/admin/events')) ?>">活动审核</a>
        <a class="btn primary" href="<?= e(url('/admin/export/registrations?format=csv')) ?>">导出报名数据</a>
    </div>
</div>

<div class="grid grid-4">
    <div class="card stat-card"><div><div class="stat-label">活动总数</div><div class="stat-value"><?= (int) $counts['total'] ?></div></div><div class="stat-icon"><?= icon('grid', 22) ?></div></div>
    <div class="card stat-card"><div><div class="stat-label">待审核</div><div class="stat-value"><?= (int) $counts['pending'] ?></div></div><div class="stat-icon orange"><?= icon('clock', 22) ?></div></div>
    <div class="card stat-card"><div><div class="stat-label">报名人次</div><div class="stat-value"><?= (int) $counts['registrations'] ?></div></div><div class="stat-icon green"><?= icon('people', 22) ?></div></div>
    <div class="card stat-card"><div><div class="stat-label">注册用户</div><div class="stat-value"><?= (int) $counts['users'] ?></div></div><div class="stat-icon red"><?= icon('grid', 22) ?></div></div>
</div>

<div class="split mt-3">
    <section class="card">
        <div class="card-head"><h3>待审核活动</h3><a class="btn ghost sm" href="<?= e(url('/admin/events?status=pending')) ?>">全部待审</a></div>
        <?php if (!$pending): ?>
            <div class="empty"><strong>暂无待审核活动</strong>所有活动都已处理。</div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th>活动</th><th>主办方</th><th>时间</th><th>操作</th></tr></thead>
                    <tbody>
                    <?php foreach ($pending as $event): ?>
                        <tr>
                            <td><div class="table-title"><?= e($event['title']) ?></div><div class="table-sub"><?= e($event['category_name'] ?? '') ?></div></td>
                            <td><?= e($event['organizer_name'] ?? '—') ?></td>
                            <td><?= e(format_datetime($event['start_time'], 'm-d H:i')) ?></td>
                            <td>
                                <div class="btn-group">
                                    <form method="post" action="<?= e(url('/admin/events/' . (int) $event['id'] . '/approve')) ?>">
                                        <?= csrf_field() ?>
                                        <button class="btn success sm" type="submit">通过</button>
                                    </form>
                                    <form method="post" action="<?= e(url('/admin/events/' . (int) $event['id'] . '/reject')) ?>" class="flex gap-1">
                                        <?= csrf_field() ?>
                                        <input type="text" name="reason" placeholder="驳回原因" style="width:120px;padding:5px 8px;font-size:12px;" required>
                                        <button class="btn danger sm" type="submit">驳回</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <aside class="grid" style="gap:16px;">
        <div class="card card-pad">
            <h3 style="margin:0 0 16px;font-size:16px;">分类活动分布</h3>
            <div class="chart-bars">
                <?php foreach ($by_category as $row): ?>
                    <div class="chart-row">
                        <span class="label"><?= e($row['name']) ?></span>
                        <span class="track"><span style="width:<?= (int) round((int) $row['total'] / $maxCategory * 100) ?>%"></span></span>
                        <span class="value"><?= (int) $row['total'] ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="card card-pad">
            <h3 style="margin:0 0 16px;font-size:16px;">近 6 个月报名</h3>
            <div class="chart-bars">
                <?php foreach ($monthly as $row): ?>
                    <div class="chart-row">
                        <span class="label"><?= e($row['month']) ?></span>
                        <span class="track"><span style="width:<?= (int) round((int) $row['total'] / $maxMonth * 100) ?>%"></span></span>
                        <span class="value"><?= (int) $row['total'] ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </aside>
</div>

<section class="card mt-3">
    <div class="card-head"><h3>最近审计日志</h3><a class="btn ghost sm" href="<?= e(url('/admin/audit')) ?>">全部日志</a></div>
    <?php if (!$recent_logs): ?>
        <div class="empty">暂无日志。</div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>时间</th><th>用户</th><th>动作</th><th>详情</th><th>IP</th></tr></thead>
                <tbody>
                <?php foreach ($recent_logs as $log): ?>
                    <tr>
                        <td><?= e(format_datetime($log['created_at'])) ?></td>
                        <td><?= e($log['real_name'] ?? '系统') ?></td>
                        <td><span class="badge muted"><?= e($log['action']) ?></span></td>
                        <td><?= e(str_limit((string) ($log['detail'] ?? ''), 50)) ?></td>
                        <td><?= e($log['ip'] ?? '—') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
