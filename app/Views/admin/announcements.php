<div class="page-head">
    <div>
        <span class="badge danger">系统后台</span>
        <h1 style="margin-top:10px;">通知公告</h1>
        <p>发布活动安排、系统维护与重要提醒。</p>
    </div>
</div>

<div class="split">
    <section class="card">
        <div class="card-head"><h3>公告列表</h3></div>
        <?php if (!$announcements): ?>
            <div class="empty">暂无公告。</div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th>标题</th><th>发布人</th><th>时间</th><th>操作</th></tr></thead>
                    <tbody>
                    <?php foreach ($announcements as $announcement): ?>
                        <tr>
                            <td><div class="table-title"><?= e($announcement['title']) ?></div><div class="table-sub"><?= e(str_limit($announcement['content'], 50)) ?></div></td>
                            <td><?= e($announcement['admin_name'] ?? '—') ?></td>
                            <td><?= e(format_datetime($announcement['created_at'])) ?></td>
                            <td>
                                <form method="post" action="<?= e(url('/admin/announcements/' . (int) $announcement['id'] . '/delete')) ?>">
                                    <?= csrf_field() ?>
                                    <button class="btn danger sm" type="submit" data-confirm="确定删除该公告吗？">删除</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
    <aside class="card card-pad">
        <h3 style="margin:0 0 16px;font-size:16px;">发布公告</h3>
        <form method="post" action="<?= e(url('/admin/announcements')) ?>">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="title">公告标题</label>
                <input id="title" type="text" name="title" placeholder="请输入公告标题" required>
            </div>
            <div class="form-group">
                <label for="content">公告内容</label>
                <textarea id="content" name="content" placeholder="请输入公告正文……" required></textarea>
            </div>
            <button class="btn primary block" type="submit">发布公告</button>
        </form>
    </aside>
</div>
<?php \App\Core\View::partial('partials/pagination', ['pagination' => $pagination, 'paginationBase' => '/admin/announcements']); ?>
