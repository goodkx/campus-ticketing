<?php
use App\Core\View;

$icons = ['学术讲座' => 'study', '志愿服务' => 'heart', '文体活动' => 'music', '社团招新' => 'people', '创新创业' => 'bulb'];
$filterUrl = function (array $changes) use ($filters): string {
    $params = array_filter(array_merge($filters, $changes));
    return url('/') . ($params ? '?' . http_build_query($params) : '') . '#discover';
};
?>
<div class="section-head">
    <h2>探索活动</h2>
    <a class="more" href="<?= e(url('/events')) ?>">查看全部 <?= icon('next', 15) ?></a>
</div>
<div class="browse-bar">
    <nav class="categories" aria-label="活动分类">
        <?php foreach (array_merge([['id' => 0, 'name' => '全部']], $categories) as $category): ?>
            <a href="<?= e($filterUrl(['category_id' => (int) $category['id']])) ?>" <?= $filters['category_id'] === (int) $category['id'] ? 'aria-current="true"' : '' ?>>
                <?= icon($icons[$category['name']] ?? 'grid') ?><?= e($category['name']) ?>
            </a>
        <?php endforeach; ?>
    </nav>
    <a class="upcoming" href="<?= e($filterUrl(['upcoming' => !$filters['upcoming']])) ?>" role="switch" aria-checked="<?= $filters['upcoming'] ? 'true' : 'false' ?>"><span></span>只看未开始</a>
</div>
<?php if (!$events): ?>
    <div class="card empty"><strong>没有符合条件的活动</strong><a href="<?= e(url('/#discover')) ?>">清除筛选，查看所有活动</a></div>
<?php else: ?>
    <div class="grid grid-4 event-grid">
        <?php foreach ($events as $event): ?>
            <?php View::partial('partials/event_card', ['event' => $event]); ?>
        <?php endforeach; ?>
    </div>
    <?php View::partial('partials/pagination', ['pagination' => $pagination, 'paginationBase' => '/', 'anchor' => '#discover']); ?>
<?php endif; ?>
