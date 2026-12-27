<div class="page-head">
    <div>
        <h1>通知公告</h1>
        <p>活动安排、报名提醒与系统通知</p>
    </div>
</div>
<?php if (!$announcements): ?>
    <div class="card empty"><strong>暂无公告</strong>新的通知会在这里出现。</div>
<?php else: ?>
    <div class="grid" style="gap:14px;">
        <?php foreach ($announcements as $announcement): ?>
            <article class="card card-pad">
                <div class="flex items-center justify-between gap-2 wrap">
                    <div>
                        <span class="badge info">公告</span>
                        <h2 style="margin:10px 0 6px;font-size:18px;">
                            <a href="<?= e(url('/announcements/' . (int) $announcement['id'])) ?>" style="color:var(--text);">
                                <?= e($announcement['title']) ?>
                            </a>
                        </h2>
                        <div class="text-muted" style="font-size:12px;">
                            <?= e(format_datetime($announcement['created_at'])) ?> · <?= e($announcement['admin_name'] ?? '管理员') ?>
                        </div>
                    </div>
                    <a class="btn ghost sm" href="<?= e(url('/announcements/' . (int) $announcement['id'])) ?>">阅读全文</a>
                </div>
                <p class="text-muted" style="margin:14px 0 0;"><?= e(str_limit($announcement['content'], 160)) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
    <?php \App\Core\View::partial('partials/pagination', ['pagination' => $pagination, 'paginationBase' => '/announcements']); ?>
<?php endif; ?>
