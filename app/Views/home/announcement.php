<div class="page-head">
    <div>
        <span class="badge info">通知公告</span>
        <h1 style="margin-top:12px;"><?= e($announcement['title']) ?></h1>
        <p><?= e(format_datetime($announcement['created_at'])) ?> · <?= e($announcement['admin_name'] ?? '管理员') ?></p>
    </div>
    <a class="btn ghost" href="<?= e(url('/announcements')) ?>">返回列表</a>
</div>
<article class="card card-pad">
    <div class="prose">
        <?= nl2br(e($announcement['content'])) ?>
    </div>
</article>
