<div class="page-head">
    <div>
        <h1>活动广场</h1>
        <p>共找到 <?= (int) $pagination['total'] ?> 场活动，优先显示可报名的活动</p>
    </div>
    <?php if (\App\Core\Auth::check() && \App\Core\Auth::is('student')): ?>
        <a class="btn ghost" href="<?= e(url('/student/tickets')) ?>">我的电子票</a>
    <?php endif; ?>
</div>

<form class="card filters" method="get" action="<?= e(url('/events')) ?>">
    <input class="grow" type="search" name="keyword" placeholder="搜索活动名称或介绍……" value="<?= e($filters['keyword']) ?>">
    <select name="category_id">
        <option value="0">全部分类</option>
        <?php foreach ($categories as $category): ?>
            <option value="<?= (int) $category['id'] ?>" <?= (int) $filters['category_id'] === (int) $category['id'] ? 'selected' : '' ?>>
                <?= e($category['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <label class="checkbox"><input type="checkbox" name="upcoming" value="1" <?= $filters['upcoming'] ? 'checked' : '' ?>> 只看未开始</label>
    <button class="btn primary" type="submit">筛选</button>
    <?php if ($filters['keyword'] !== '' || $filters['category_id'] || $filters['upcoming']): ?>
        <a class="btn ghost" href="<?= e(url('/events')) ?>">重置</a>
    <?php endif; ?>
</form>

<?php if (!$events): ?>
    <div class="card empty mt-3">
        <strong>没有符合条件的活动</strong>
        试试更换关键词、分类，或取消“只看未开始”。
    </div>
<?php else: ?>
    <div class="grid grid-4 event-grid mt-3">
        <?php foreach ($events as $event): ?>
            <?php \App\Core\View::partial('partials/event_card', ['event' => $event]); ?>
        <?php endforeach; ?>
    </div>
    <?php \App\Core\View::partial('partials/pagination', ['pagination' => $pagination, 'paginationBase' => '/events']); ?>
<?php endif; ?>
