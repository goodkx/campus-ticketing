<div class="page-head">
    <div>
        <span class="badge info">报名名单</span>
        <h1 style="margin-top:10px;"><?= e($event['title']) ?></h1>
        <p><?= e(format_datetime($event['start_time'])) ?> · <?= e($event['venue_name'] ?? '待定') ?></p>
    </div>
    <div class="btn-group">
        <a class="btn ghost" href="<?= e(url('/organizer/events')) ?>">返回活动</a>
        <a class="btn soft" href="<?= e(url('/organizer/events/' . (int) $event['id'] . '/registrations/export?format=csv')) ?>">导出 CSV</a>
        <a class="btn ghost" href="<?= e(url('/organizer/events/' . (int) $event['id'] . '/registrations/export?format=html')) ?>">导出 HTML</a>
        <a class="btn primary" href="<?= e(url('/organizer/events/' . (int) $event['id'] . '/checkin')) ?>">现场签到</a>
    </div>
</div>

<form class="card filters" method="get" action="<?= e(url('/organizer/events/' . (int) $event['id'] . '/registrations')) ?>">
    <input class="grow" type="search" name="keyword" placeholder="姓名 / 账号 / 学号 / 票号……" value="<?= e($keyword) ?>">
    <select name="status">
        <option value="">全部状态</option>
        <?php foreach (status_map('registration') as $key => $label): ?>
            <option value="<?= e($key) ?>" <?= $status === $key ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn primary" type="submit">筛选</button>
    <a class="btn ghost" href="<?= e(url('/organizer/events/' . (int) $event['id'] . '/registrations')) ?>">重置</a>
</form>

<?php if (!$registrations): ?>
    <div class="card empty mt-3"><strong>暂无报名记录</strong>活动发布后，报名名单会显示在这里。</div>
<?php else: ?>
    <div class="card mt-3">
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>学生</th><th>联系方式</th><th>票号</th><th>状态</th><th>报名时间</th><th>签到时间</th></tr></thead>
                <tbody>
                <?php foreach ($registrations as $registration): ?>
                    <tr>
                        <td><div class="table-title"><?= e($registration['real_name']) ?></div><div class="table-sub"><?= e($registration['username']) ?> · <?= e($registration['student_no'] ?? '') ?></div></td>
                        <td><?= e($registration['phone'] ?? '—') ?></td>
                        <td><span class="ticket-code" style="font-size:12px;"><?= e($registration['ticket_code']) ?></span></td>
                        <td><span class="badge <?= status_class($registration['status']) ?>"><?= e(status_text($registration['status'], 'registration')) ?></span></td>
                        <td><?= e(format_datetime($registration['registered_at'])) ?></td>
                        <td><?= e(format_datetime($registration['checked_in_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php \App\Core\View::partial('partials/pagination', ['pagination' => $pagination, 'paginationBase' => '/organizer/events/' . (int) $event['id'] . '/registrations']); ?>
<?php endif; ?>
