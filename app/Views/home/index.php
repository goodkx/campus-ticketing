<?php
use App\Core\View;

$slides = [];
$musicSlide = null;
$available = array_filter($featured, function (array $event): bool {
    return event_state($event) === '报名中';
});
$featured = $available ?: $featured;
foreach ($featured as $item) {
    if ($musicSlide === null && preg_match('/音乐|歌手|乐队/u', $item['title'])) {
        $musicSlide = $item;
    } else {
        $slides[] = $item;
    }
}
if ($musicSlide !== null) {
    array_unshift($slides, $musicSlide);
}
$slides = array_slice($slides, 0, 3);
?>
<?php if ($slides): ?>
<section class="spotlight" aria-label="精选活动">
    <div aria-live="polite">
        <?php foreach ($slides as $index => $item): ?>
            <article class="slide" <?= $index ? 'hidden' : '' ?>>
                <?php View::partial('partials/cover', ['event' => $item, 'priority' => $index === 0]); ?>
                <div class="slide-info">
                    <div class="feature-label"><?= icon('wave', 23) ?> <?= event_state($item) === '已结束' ? '精彩回顾' : '校园精选' ?></div>
                    <h1><?= e($item['title']) ?></h1>
                    <div class="slide-meta">
                        <span><?= icon('date') ?> <?= e(format_datetime($item['start_time'], 'Y年n月j日 H:i')) ?></span>
                        <span><?= icon('pin') ?> <?= e($item['venue_name'] ?? '地点待定') ?></span>
                    </div>
                    <a class="feature-link" href="<?= e(url('/events/' . (int) $item['id'])) ?>">查看详情 <?= icon('arrow', 20) ?></a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
    <?php if (count($slides) > 1): ?>
        <div class="dots">
            <?php foreach ($slides as $index => $item): ?>
                <button data-slide="<?= $index ?>" aria-label="第 <?= $index + 1 ?> 场：<?= e($item['title']) ?>" aria-pressed="<?= $index ? 'false' : 'true' ?>"></button>
            <?php endforeach; ?>
        </div>
        <div class="arrows">
            <button data-step="-1" aria-label="上一场"><?= icon('prev', 19) ?></button>
            <button data-step="1" aria-label="下一场"><?= icon('next', 19) ?></button>
        </div>
    <?php endif; ?>
</section>
<?php endif; ?>
<section id="discover" aria-label="探索活动" aria-live="polite">
    <?php View::partial('home/discover', $discovery); ?>
</section>
<?php if ($announcements): ?>
<section class="bulletins">
    <div class="section-head">
        <h2>通知公告</h2>
        <a class="more" href="<?= e(url('/announcements')) ?>">全部公告 <?= icon('next', 15) ?></a>
    </div>
    <div class="card">
        <?php foreach ($announcements as $announcement): ?>
            <a href="<?= e(url('/announcements/' . (int) $announcement['id'])) ?>">
                <?= icon('notice', 20) ?><strong><?= e($announcement['title']) ?></strong>
                <time><?= e(format_date($announcement['created_at'])) ?></time><?= icon('next', 15) ?>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
<div class="totals">
    <?php foreach (['events' => '已发布活动', 'registrations' => '累计报名人次', 'students' => '注册学生', 'checked_in' => '现场签到'] as $key => $label): ?>
        <span><b><?= (int) $stats[$key] ?></b><?= e($label) ?></span>
    <?php endforeach; ?>
</div>
