<div class="page-head">
    <div>
        <span class="badge danger">系统后台</span>
        <h1 style="margin-top:10px;">活动审核</h1>
        <p>审核主办方提交的活动，通过后自动发布到活动广场。</p>
    </div>
</div>

<form class="card filters" method="get" action="<?= e(url('/admin/events')) ?>">
    <input class="grow" type="search" name="keyword" placeholder="活动标题 / 主办方……" value="<?= e($keyword) ?>">
    <select name="status">
        <option value="">全部状态</option>
        <?php foreach (status_map('event') as $key => $label): ?>
            <option value="<?= e($key) ?>" <?= $status === $key ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn primary" type="submit">筛选</button>
    <a class="btn ghost" href="<?= e(url('/admin/events')) ?>">重置</a>
</form>

<?php if (!$events): ?>
    <div class="card empty mt-3"><strong>没有符合条件的活动</strong>换个筛选条件试试。</div>
<?php else: ?>
    <div class="card mt-3">
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>活动</th><th>主办方</th><th>时间 / 场地</th><th>状态</th><th>报名</th><th>操作</th></tr></thead>
                <tbody>
                <?php foreach ($events as $event): ?>
                    <tr>
                        <td>
                            <div class="table-title"><a href="<?= e(url('/events/' . (int) $event['id'])) ?>"><?= e($event['title']) ?></a></div>
                            <div class="table-sub"><?= e($event['category_name'] ?? '未分类') ?></div>
                            <?php if ($event['status'] === 'rejected' && !empty($event['reject_reason'])): ?>
                                <div class="text-danger" style="font-size:12px;">驳回：<?= e($event['reject_reason']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td><?= e($event['organizer_name'] ?? '—') ?></td>
                        <td><div><?= e(format_datetime($event['start_time'], 'Y-m-d H:i')) ?></div><div class="table-sub"><?= e($event['venue_name'] ?? '') ?></div></td>
                        <td><span class="badge <?= status_class($event['status']) ?>"><?= e(status_text($event['status'], 'event')) ?></span></td>
                        <td><?= (int) $event['registered_count'] ?> / <?= (int) $event['capacity'] ?></td>
                        <td>
                            <?php if ($event['status'] === 'pending'): ?>
                                <div class="btn-group">
                                    <form method="post" action="<?= e(url('/admin/events/' . (int) $event['id'] . '/approve')) ?>">
                                        <?= csrf_field() ?>
                                        <button class="btn success sm" type="submit">通过</button>
                                    </form>
                                    <form method="post" action="<?= e(url('/admin/events/' . (int) $event['id'] . '/reject')) ?>" class="flex gap-1">
                                        <?= csrf_field() ?>
                                        <input type="text" name="reason" placeholder="原因" style="width:110px;padding:5px 8px;font-size:12px;" required>
                                        <button class="btn danger sm" type="submit">驳回</button>
                                    </form>
                                </div>
                            <?php else: ?>
                                <span class="text-muted" style="font-size:12px;">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php \App\Core\View::partial('partials/pagination', ['pagination' => $pagination, 'paginationBase' => '/admin/events']); ?>
<?php endif; ?>
