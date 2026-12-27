<div class="page-head">
    <div>
        <span class="badge info">主办方中心</span>
        <h1 style="margin-top:10px;">活动管理</h1>
        <p>草稿可继续编辑，提交审核通过后自动发布。</p>
    </div>
    <a class="btn primary" href="<?= e(url('/organizer/events/create')) ?>">+ 发布新活动</a>
</div>

<form class="card filters" method="get" action="<?= e(url('/organizer/events')) ?>">
    <input class="grow" type="search" name="keyword" placeholder="搜索活动标题……" value="<?= e($keyword) ?>">
    <select name="status">
        <option value="">全部状态</option>
        <?php foreach (status_map('event') as $key => $label): ?>
            <option value="<?= e($key) ?>" <?= $status === $key ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn primary" type="submit">筛选</button>
    <a class="btn ghost" href="<?= e(url('/organizer/events')) ?>">重置</a>
</form>

<?php if (!$events): ?>
    <div class="card empty mt-3"><strong>没有符合条件的活动</strong>换个筛选条件，或创建新活动。</div>
<?php else: ?>
    <div class="card mt-3">
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>活动</th><th>时间 / 场地</th><th>状态</th><th>报名</th><th>操作</th></tr></thead>
                <tbody>
                <?php foreach ($events as $event): ?>
                    <tr>
                        <td>
                            <div class="table-title"><?= e($event['title']) ?></div>
                            <div class="table-sub"><?= e($event['category_name'] ?? '未分类') ?></div>
                        </td>
                        <td>
                            <div><?= e(format_datetime($event['start_time'], 'Y-m-d H:i')) ?></div>
                            <div class="table-sub"><?= e($event['venue_name'] ?? '待定') ?></div>
                        </td>
                        <td><span class="badge <?= status_class($event['status']) ?>"><?= e(status_text($event['status'], 'event')) ?></span></td>
                        <td><?= (int) $event['registered_count'] ?> / <?= (int) $event['capacity'] ?></td>
                        <td>
                            <div class="btn-group">
                                <a class="btn ghost sm" href="<?= e(url('/organizer/events/' . (int) $event['id'] . '/edit')) ?>">编辑</a>
                                <a class="btn ghost sm" href="<?= e(url('/organizer/events/' . (int) $event['id'] . '/registrations')) ?>">名单</a>
                                <a class="btn soft sm" href="<?= e(url('/organizer/events/' . (int) $event['id'] . '/checkin')) ?>">签到</a>
                                <?php if (in_array($event['status'], ['draft', 'rejected'], true)): ?>
                                    <form method="post" action="<?= e(url('/organizer/events/' . (int) $event['id'] . '/submit')) ?>">
                                        <?= csrf_field() ?>
                                        <button class="btn primary sm" type="submit">提交审核</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php \App\Core\View::partial('partials/pagination', ['pagination' => $pagination, 'paginationBase' => '/organizer/events']); ?>
<?php endif; ?>
