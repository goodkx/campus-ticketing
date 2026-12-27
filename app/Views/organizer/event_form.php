<?php
$isEdit = $event !== null;
$value = function (string $key, string $default = '') use ($event) {
    return old($key, $event[$key] ?? $default);
};
$dateValue = function (string $key) use ($event) {
    $raw = old($key, $event[$key] ?? '');
    if ($raw === '') {
        return '';
    }
    $ts = strtotime((string) $raw);
    return $ts ? date('Y-m-d\TH:i', $ts) : '';
};
$poster = $isEdit ? ($event['poster'] ?? '') : '';
?>
<div class="page-head">
    <div>
        <span class="badge info">主办方中心</span>
        <h1 style="margin-top:10px;"><?= $isEdit ? '编辑活动' : '发布新活动' ?></h1>
        <p><?= $isEdit ? '修改活动信息后保存，已发布活动会同步更新。' : '先保存草稿，完善信息后提交管理员审核。' ?></p>
    </div>
    <a class="btn ghost" href="<?= e(url('/organizer/events')) ?>">返回列表</a>
</div>

<?php if ($isEdit): ?>
    <div class="flex items-center gap-1 wrap mb-2">
        <span class="badge <?= status_class($event['status']) ?>"><?= e(status_text($event['status'], 'event')) ?></span>
        <?php if ($event['status'] === 'rejected'): ?>
            <span class="text-danger" style="font-size:13px;">驳回原因：<?= e($event['reject_reason'] ?? '—') ?></span>
        <?php endif; ?>
        <span class="text-muted" style="font-size:12px;">创建于 <?= e(format_datetime($event['created_at'])) ?></span>
    </div>
<?php endif; ?>

<form class="card card-pad" method="post" enctype="multipart/form-data"
      action="<?= e(url($isEdit ? '/organizer/events/' . (int) $event['id'] : '/organizer/events')) ?>">
    <?= csrf_field() ?>
    <div class="form-row">
        <div class="form-group">
            <label for="title">活动标题</label>
            <input id="title" type="text" name="title" value="<?= e($value('title')) ?>" placeholder="例如：校园十佳歌手大赛" required>
        </div>
        <div class="form-group">
            <label for="capacity">活动容量</label>
            <input id="capacity" type="number" name="capacity" min="1" max="5000" value="<?= e($value('capacity', '100')) ?>" required>
        </div>
    </div>
    <div class="form-row">
        <div class="form-group">
            <label for="category_id">活动分类</label>
            <select id="category_id" name="category_id" required>
                <option value="">请选择分类</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int) $category['id'] ?>" <?= (string) $value('category_id') === (string) $category['id'] ? 'selected' : '' ?>>
                        <?= e($category['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="venue_id">活动场地</label>
            <select id="venue_id" name="venue_id" required>
                <option value="">请选择场地</option>
                <?php foreach ($venues as $venue): ?>
                    <option value="<?= (int) $venue['id'] ?>" <?= (string) $value('venue_id') === (string) $venue['id'] ? 'selected' : '' ?>>
                        <?= e($venue['name']) ?>（容量 <?= (int) $venue['capacity'] ?>）
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="form-row-3">
        <div class="form-group">
            <label for="start_time">开始时间</label>
            <input id="start_time" type="datetime-local" name="start_time" value="<?= e($dateValue('start_time')) ?>" required>
        </div>
        <div class="form-group">
            <label for="end_time">结束时间</label>
            <input id="end_time" type="datetime-local" name="end_time" value="<?= e($dateValue('end_time')) ?>" required>
        </div>
        <div class="form-group">
            <label for="registration_deadline">报名截止时间</label>
            <input id="registration_deadline" type="datetime-local" name="registration_deadline" value="<?= e($dateValue('registration_deadline')) ?>" required>
        </div>
    </div>
    <div class="form-group">
        <label for="description">活动介绍</label>
        <textarea id="description" name="description" placeholder="介绍活动主题、流程、参与对象、注意事项等……" required><?= e($value('description')) ?></textarea>
        <div class="form-help">建议 100 字以上，报名学生会在活动详情页看到这段介绍。</div>
    </div>
    <div class="form-row">
        <div class="form-group">
            <label for="poster">活动海报</label>
            <input id="poster" type="file" name="poster" accept="image/*" data-preview="#posterPreview">
            <div class="form-help">支持 jpg / png / gif / webp，不超过 2MB；不上传则使用默认封面。</div>
        </div>
        <div class="form-group">
            <label>封面预览</label>
            <img id="posterPreview" src="<?= e($poster ? upload_url($poster) : asset('img/placeholder.svg')) ?>" alt="封面预览"
                 style="width:100%;height:150px;object-fit:cover;border-radius:12px;border:1px solid var(--line);">
        </div>
    </div>
    <div class="btn-group mt-2">
        <button class="btn primary" type="submit"><?= $isEdit ? '保存修改' : '保存草稿' ?></button>
        <a class="btn ghost" href="<?= e(url('/organizer/events')) ?>">取消</a>
    </div>
</form>

<?php if ($isEdit): ?>
    <div class="card card-pad mt-2">
        <div class="flex items-center justify-between gap-2 wrap">
            <div>
                <h3 style="margin:0 0 4px;font-size:15px;">活动操作</h3>
                <p class="text-muted" style="margin:0;font-size:13px;">提交审核后由管理员发布；已有报名的活动不能直接删除。</p>
            </div>
            <div class="btn-group">
                <?php if (in_array($event['status'], ['draft', 'rejected'], true)): ?>
                    <form method="post" action="<?= e(url('/organizer/events/' . (int) $event['id'] . '/submit')) ?>">
                        <?= csrf_field() ?>
                        <button class="btn primary" type="submit">提交管理员审核</button>
                    </form>
                <?php endif; ?>
                <form method="post" action="<?= e(url('/organizer/events/' . (int) $event['id'] . '/delete')) ?>">
                    <?= csrf_field() ?>
                    <button class="btn danger" type="submit" data-confirm="确定删除该活动吗？此操作不可恢复。">删除活动</button>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>
